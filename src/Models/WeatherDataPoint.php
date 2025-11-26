<?php

namespace WeatherApi\Models;

class WeatherDataPoint
{
    private string $time;
    private float $temperature;

    public function __construct(string $time, float $temperature)
    {
        $this->time = $time;
        $this->temperature = $temperature;
    }

    public function getTime(): string
    {
        return $this->time;
    }

    public function getTemperature(): float
    {
        return $this->temperature;
    }
}
