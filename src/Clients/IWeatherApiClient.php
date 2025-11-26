<?php

namespace WeatherApi\Clients;

use WeatherApi\Models\WeatherApiResponse;

interface IWeatherApiClient
{
    public function fetchWeatherData(string $startDate, string $endDate): WeatherApiResponse;
}
