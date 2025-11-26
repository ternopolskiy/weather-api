<?php

namespace WeatherApi\Models;

class AggregatedData
{
    private array $groups;
    private TemperatureStats $overallStats;

    public function __construct(array $groups, TemperatureStats $overallStats)
    {
        $this->groups = $groups;
        $this->overallStats = $overallStats;
    }

    public function getGroups(): array
    {
        return $this->groups;
    }

    public function getOverallStats(): TemperatureStats
    {
        return $this->overallStats;
    }
}
