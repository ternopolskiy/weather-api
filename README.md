# Weather API - Визуализация погодных данных

Веб-приложение для получения, обработки и визуализации температурных данных из Open-Meteo API.

## Быстрый старт

```bash
# Запуск сервера
php -S localhost:8000

# Откройте в браузере
http://localhost:8000/index.html
```

## Функционал

### Главная страница
![Главная страница](screenshots/Screenshot_1.png)

### График температуры
![График](screenshots/Screenshot_2.png)

### Интерактивные подсказки
![Tooltips](screenshots/Screenshot_3.png)

### Окно терминала
![Terminal](screenshots/Screenshot_4.png)

## Возможности

- Получение данных от Open-Meteo API
- Валидация параметров запроса
- Группировка данных по часам (1-6 часов)
- Расчет статистики (среднее, минимум, максимум)
- Интерактивный график на Canvas
- Tooltips при наведении на точки данных
- Обработка ошибок

## Технологии

**Backend:**
- PHP 8.x
- ООП с SOLID принципами
- Dependency Injection
- PSR-4 Autoloading

**Frontend:**
- Vanilla JavaScript
- Canvas API
- Fetch API
- ООП архитектура

## Структура проекта

```
weather-api/
├── api.php              # Backend API endpoint
├── index.html           # Главная страница
├── script.js            # JavaScript логика
├── styles.css           # Стили
├── src/                 # PHP классы
│   ├── Clients/         # HTTP клиенты
│   ├── Models/          # Модели данных
│   ├── Services/        # Бизнес-логика
│   └── Validators/      # Валидация
└── vendor/              # Autoloader
```

## API

### GET /api.php

**Параметры:**
- `from` (optional) - Unix timestamp начала интервала
- `to` (optional) - Unix timestamp конца интервала
- `group_hours` (optional) - Шаг группировки (1-6 часов)

**Пример:**
```
GET /api.php?from=1732579200&to=1732665600&group_hours=4
```

**Ответ:**
```json
{
  "success": true,
  "timestamp": 1732665600,
  "data": {
    "groups": [...],
    "overall": {
      "avg": 1.85,
      "min": -0.4,
      "max": 5.2
    }
  }
}
```

## Требования

- PHP >= 7.4
- Современный веб-браузер

## Ternopolskiy

Тестовое задание - 2025
