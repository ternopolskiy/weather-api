<?php

namespace WeatherApi\Services;

use WeatherApi\Models\AggregatedData;
use WeatherApi\Models\TemperatureGroup;
use WeatherApi\Models\TemperatureStats;

class TemperatureAggregator implements ITemperatureAggregator
{
    public function aggregate(array $temperatureData, int $groupHours): AggregatedData
    {
        $times = $temperatureData['time'] ?? [];
        $temperatures = $temperatureData['temperature_2m'] ?? [];

        if (empty($times) || empty($temperatures)) {
            throw new \InvalidArgumentException('Temperature data cannot be empty');
        }

        $groups = $this->createGroups($times, $temperatures, $groupHours);
        $overallStats = $this->calculateOverallStats($temperatures);

        return new AggregatedData($groups, $overallStats);
    }

    private function createGroups(array $times, array $temperatures, int $groupHours): array
    {
        $groups = [];
        $dataCount = count($times);
        
        for ($i = 0; $i < $dataCount; $i += $groupHours) {
            $groupTemps = [];
            $startTime = $times[$i];
            $endIndex = min($i + $groupHours - 1, $dataCount - 1);
            $endTime = $times[$endIndex];

            for ($j = $i; $j <= $endIndex && $j < $dataCount; $j++) {
                $groupTemps[] = $temperatures[$j];
            }

            if (!empty($groupTemps)) {
                $stats = $this->calculateStats($groupTemps);
                
                $groups[] = new TemperatureGroup(
                    $startTime,
                    $endTime,
                    $stats['avg'],
                    $stats['min'],
                    $stats['max']
                );
            }
        }

        return $groups;
    }

    private function calculateStats(array $temperatures): array
    {
        if (empty($temperatures)) {
            return ['avg' => 0.0, 'min' => 0.0, 'max' => 0.0];
        }

        $sum = array_sum($temperatures);
        $count = count($temperatures);
        $avg = $sum / $count;
        $min = min($temperatures);
        $max = max($temperatures);

        return [
            'avg' => round($avg, 2),
            'min' => round($min, 2),
            'max' => round($max, 2)
        ];
    }

    private function calculateOverallStats(array $temperatures): TemperatureStats
    {
        $stats = $this->calculateStats($temperatures);
        
        return new TemperatureStats(
            $stats['avg'],
            $stats['min'],
            $stats['max']
        );
    }
}
