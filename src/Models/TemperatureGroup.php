<?php

namespace WeatherApi\Models;

class TemperatureGroup
{
    private string $startTime;
    private string $endTime;
    private float $avgTemperature;
    private float $minTemperature;
    private float $maxTemperature;

    public function __construct(
        string $startTime,
        string $endTime,
        float $avgTemperature,
        float $minTemperature,
        float $maxTemperature
    ) {
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->avgTemperature = $avgTemperature;
        $this->minTemperature = $minTemperature;
        $this->maxTemperature = $maxTemperature;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function getEndTime(): string
    {
        return $this->endTime;
    }

    public function getAvgTemperature(): float
    {
        return $this->avgTemperature;
    }

    public function getMinTemperature(): float
    {
        return $this->minTemperature;
    }

    public function getMaxTemperature(): float
    {
        return $this->maxTemperature;
    }

    public function toArray(): array
    {
        return [
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
            'avgTemperature' => $this->avgTemperature,
            'minTemperature' => $this->minTemperature,
            'maxTemperature' => $this->maxTemperature
        ];
    }
}
