class InputValidator {
    constructor() {
        this.errors = [];
    }

    validateTimeRange(from, to) {
        this.errors = [];
        
        if (!from || !to) {
            this.errors.push('Необходимо указать начало и конец интервала');
            return false;
        }

        const fromTime = new Date(from).getTime();
        const toTime = new Date(to).getTime();

        if (fromTime >= toTime) {
            this.errors.push('Начало интервала должно быть раньше конца');
            return false;
        }

        const diffHours = (toTime - fromTime) / (1000 * 60 * 60);
        if (diffHours > 24) {
            this.errors.push('Интервал не должен превышать 24 часа');
            return false;
        }

        return true;
    }

    validateGroupHours(hours) {
        const h = parseInt(hours);
        
        if (isNaN(h) || h < 1 || h > 6) {
            this.errors.push('Шаг группировки должен быть от 1 до 6 часов');
            return false;
        }

        return true;
    }

    getValidationErrors() {
        return this.errors;
    }
}

class ApiResponse {
    constructor(success, data, error) {
        this.success = success;
        this.data = data;
        this.error = error;
    }

    isSuccess() {
        return this.success;
    }

    getData() {
        return this.data;
    }

    getError() {
        return this.error;
    }
}

class ApiClient {
    constructor(baseUrl = 'api.php') {
        if (window.location.pathname.includes('/test_weapi/')) {
            this.baseUrl = '/test_weapi/' + baseUrl;
        } else {
            this.baseUrl = baseUrl;
        }
    }

    async fetchWeatherData(from, to, groupHours) {
        try {
            const fromTimestamp = Math.floor(new Date(from).getTime() / 1000);
            const toTimestamp = Math.floor(new Date(to).getTime() / 1000);

            const params = new URLSearchParams({
                from: fromTimestamp,
                to: toTimestamp,
                group_hours: groupHours
            });

            const response = await fetch(`${this.baseUrl}?${params.toString()}`);
            const data = await response.json();

            if (data.success) {
                return new ApiResponse(true, data.data, null);
            } else {
                return new ApiResponse(false, null, data.error || 'Ошибка получения данных');
            }
        } catch (error) {
            return new ApiResponse(false, null, 'Ошибка соединения с сервером: ' + error.message);
        }
    }
}

class ChartRenderer {
    constructor(canvasElement) {
        this.canvas = canvasElement;
        this.ctx = canvasElement.getContext('2d');
        this.padding = { top: 40, right: 40, bottom: 60, left: 60 };
        this.data = null;
        this.dataPoints = [];
        this.tooltip = null;
        this._setupTooltips();
    }

    render(data) {
        this.data = data;
        this.clear();
        
        if (!data || !data.groups || data.groups.length === 0) {
            this._drawNoData();
            return;
        }

        this._setupCanvas();
        this._drawGrid();
        this._drawAxes();
        this._drawDataPoints();
        this._drawPolyline();
    }

    clear() {
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        this.dataPoints = [];
    }

    _setupCanvas() {
        const rect = this.canvas.getBoundingClientRect();
        this.canvas.width = rect.width * window.devicePixelRatio;
        this.canvas.height = rect.height * window.devicePixelRatio;
        this.ctx.scale(window.devicePixelRatio, window.devicePixelRatio);
        this.width = rect.width;
        this.height = rect.height;
    }

    _drawGrid() {
        this.ctx.strokeStyle = '#e0e0e0';
        this.ctx.lineWidth = 1;

        const chartWidth = this.width - this.padding.left - this.padding.right;
        const chartHeight = this.height - this.padding.top - this.padding.bottom;

        for (let i = 0; i <= 10; i++) {
            const y = this.padding.top + (chartHeight / 10) * i;
            this.ctx.beginPath();
            this.ctx.moveTo(this.padding.left, y);
            this.ctx.lineTo(this.width - this.padding.right, y);
            this.ctx.stroke();
        }
    }

    _drawAxes() {
        const chartWidth = this.width - this.padding.left - this.padding.right;
        const chartHeight = this.height - this.padding.top - this.padding.bottom;

        this.ctx.strokeStyle = '#333';
        this.ctx.lineWidth = 2;

        // Ось Y
        this.ctx.beginPath();
        this.ctx.moveTo(this.padding.left, this.padding.top);
        this.ctx.lineTo(this.padding.left, this.height - this.padding.bottom);
        this.ctx.stroke();

        // Ось X
        this.ctx.beginPath();
        this.ctx.moveTo(this.padding.left, this.height - this.padding.bottom);
        this.ctx.lineTo(this.width - this.padding.right, this.height - this.padding.bottom);
        this.ctx.stroke();

        // Метки оси Y (температура)
        const minTemp = this.data.overall.min;
        const maxTemp = this.data.overall.max;
        const tempRange = maxTemp - minTemp;

        this.ctx.fillStyle = '#333';
        this.ctx.font = '12px Arial';
        this.ctx.textAlign = 'right';

        for (let i = 0; i <= 5; i++) {
            const temp = minTemp + (tempRange / 5) * i;
            const y = this.height - this.padding.bottom - (chartHeight / 5) * i;
            this.ctx.fillText(temp.toFixed(1) + '°C', this.padding.left - 10, y + 4);
        }

        // Метки оси X (время)
        this.ctx.textAlign = 'center';
        this.data.groups.forEach((group, index) => {
            const x = this.padding.left + (chartWidth / (this.data.groups.length - 1 || 1)) * index;
            const time = new Date(group.startTime).toLocaleTimeString('ru-RU', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            this.ctx.fillText(time, x, this.height - this.padding.bottom + 20);
        });
    }

    _drawDataPoints() {
        const chartWidth = this.width - this.padding.left - this.padding.right;
        const chartHeight = this.height - this.padding.top - this.padding.bottom;
        const minTemp = this.data.overall.min;
        const maxTemp = this.data.overall.max;
        const tempRange = maxTemp - minTemp || 1;

        this.ctx.fillStyle = '#667eea';
        this.ctx.strokeStyle = '#fff';
        this.ctx.lineWidth = 2;

        this.data.groups.forEach((group, index) => {
            const x = this.padding.left + (chartWidth / (this.data.groups.length - 1 || 1)) * index;
            const normalizedTemp = (group.avgTemperature - minTemp) / tempRange;
            const y = this.height - this.padding.bottom - (normalizedTemp * chartHeight);

            this.ctx.beginPath();
            this.ctx.arc(x, y, 6, 0, Math.PI * 2);
            this.ctx.fill();
            this.ctx.stroke();

            this.dataPoints.push({ x, y, group });
        });
    }

    _drawPolyline() {
        if (this.dataPoints.length < 2) return;

        this.ctx.strokeStyle = '#667eea';
        this.ctx.lineWidth = 3;
        this.ctx.beginPath();

        this.dataPoints.forEach((point, index) => {
            if (index === 0) {
                this.ctx.moveTo(point.x, point.y);
            } else {
                this.ctx.lineTo(point.x, point.y);
            }
        });

        this.ctx.stroke();
    }

    _drawNoData() {
        this.ctx.fillStyle = '#999';
        this.ctx.font = '18px Arial';
        this.ctx.textAlign = 'center';
        this.ctx.fillText('Нет данных для отображения', this.width / 2, this.height / 2);
    }

    _setupTooltips() {
        this.tooltip = document.createElement('div');
        this.tooltip.style.position = 'absolute';
        this.tooltip.style.background = 'rgba(0, 0, 0, 0.8)';
        this.tooltip.style.color = 'white';
        this.tooltip.style.padding = '10px';
        this.tooltip.style.borderRadius = '5px';
        this.tooltip.style.pointerEvents = 'none';
        this.tooltip.style.display = 'none';
        this.tooltip.style.zIndex = '1000';
        this.tooltip.style.fontSize = '14px';
        document.body.appendChild(this.tooltip);

        this.canvas.addEventListener('mousemove', (e) => {
            const rect = this.canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const hoveredPoint = this._findNearestPoint(x, y);

            if (hoveredPoint) {
                this._showTooltip(hoveredPoint, e.clientX, e.clientY);
                this.canvas.style.cursor = 'pointer';
            } else {
                this._hideTooltip();
                this.canvas.style.cursor = 'default';
            }
        });

        this.canvas.addEventListener('mouseleave', () => {
            this._hideTooltip();
        });
    }

    _findNearestPoint(mouseX, mouseY) {
        const threshold = 15;

        for (const point of this.dataPoints) {
            const distance = Math.sqrt(
                Math.pow(point.x - mouseX, 2) + Math.pow(point.y - mouseY, 2)
            );

            if (distance <= threshold) {
                return point;
            }
        }

        return null;
    }

    _showTooltip(point, clientX, clientY) {
        const group = point.group;
        const startTime = new Date(group.startTime).toLocaleString('ru-RU');
        const endTime = new Date(group.endTime).toLocaleString('ru-RU');

        this.tooltip.innerHTML = `
            <strong>Период:</strong><br>
            ${startTime} - ${endTime}<br><br>
            <strong>Средняя:</strong> ${group.avgTemperature.toFixed(1)}°C<br>
            <strong>Минимальная:</strong> ${group.minTemperature.toFixed(1)}°C<br>
            <strong>Максимальная:</strong> ${group.maxTemperature.toFixed(1)}°C
        `;

        this.tooltip.style.left = (clientX + 15) + 'px';
        this.tooltip.style.top = (clientY + 15) + 'px';
        this.tooltip.style.display = 'block';
    }

    _hideTooltip() {
        this.tooltip.style.display = 'none';
    }
}

class WeatherController {
    constructor(apiClient, chartRenderer, inputValidator) {
        this.apiClient = apiClient;
        this.chartRenderer = chartRenderer;
        this.inputValidator = inputValidator;
        
        this.form = document.getElementById('weatherForm');
        this.fromInput = document.getElementById('fromInput');
        this.toInput = document.getElementById('toInput');
        this.groupHoursInput = document.getElementById('groupHoursInput');
        this.errorMessage = document.getElementById('errorMessage');
        this.loading = document.getElementById('loading');
    }

    initialize() {
        this._setDefaultValues();
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }

    _setDefaultValues() {
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);

        this.fromInput.value = this._formatDateTimeLocal(today);
        this.toInput.value = this._formatDateTimeLocal(tomorrow);
    }

    _formatDateTimeLocal(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    async handleSubmit(e) {
        e.preventDefault();

        const from = this.fromInput.value;
        const to = this.toInput.value;
        const groupHours = this.groupHoursInput.value;

        const timeRangeValid = this.inputValidator.validateTimeRange(from, to);
        const groupHoursValid = this.inputValidator.validateGroupHours(groupHours);

        if (!timeRangeValid || !groupHoursValid) {
            this.displayError(this.inputValidator.getValidationErrors().join(', '));
            return;
        }

        this.loading.classList.add('show');
        this.errorMessage.classList.remove('show');
        this.chartRenderer.clear();

        try {
            const response = await this.apiClient.fetchWeatherData(from, to, groupHours);

            this.loading.classList.remove('show');

            if (response.isSuccess()) {
                this.displaySuccess(response.getData());
            } else {
                this.displayError(response.getError());
            }
        } catch (error) {
            this.loading.classList.remove('show');
            this.displayError('Произошла ошибка при получении данных');
        }
    }

    displayError(message) {
        this.errorMessage.textContent = message;
        this.errorMessage.classList.add('show');
        this.chartRenderer.clear();
    }

    displaySuccess(data) {
        this.errorMessage.classList.remove('show');
        this.chartRenderer.render(data);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('weatherChart');
    
    const apiClient = new ApiClient('api.php');
    const chartRenderer = new ChartRenderer(canvas);
    const inputValidator = new InputValidator();
    
    const controller = new WeatherController(apiClient, chartRenderer, inputValidator);
    controller.initialize();
});
