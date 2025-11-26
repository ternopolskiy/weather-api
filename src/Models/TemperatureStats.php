<?php

namespace WeatherApi\Models;

class TemperatureStats
{
    private float $avg;
    private float $min;
    private float $max;

    public function __construct(float $avg, float $min, float $max)
    {
        $this->avg = $avg;
        $this->min = $min;
        $this->max = $max;
    }

    public function getAvg(): float
    {
        return $this->avg;
    }

    public function getMin(): float
    {
        return $this->min;
    }

    public function getMax(): float
    {
        return $this->max;
    }

    public function toArray(): array
    {
        return [
            'avg' => $this->avg,
            'min' => $this->min,
            'max' => $this->max
        ];
    }
}
