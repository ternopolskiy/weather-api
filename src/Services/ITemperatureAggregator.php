<?php

namespace WeatherApi\Services;

use WeatherApi\Models\AggregatedData;

interface ITemperatureAggregator
{
    public function aggregate(array $temperatureData, int $groupHours): AggregatedData;
}
