<?php

namespace WeatherApi\Clients;

use WeatherApi\Models\WeatherApiResponse;

class WeatherApiClient implements IWeatherApiClient
{
    private const API_URL = 'https://archive-api.open-meteo.com/v1/archive';
    private const LATITUDE = '52.52';
    private const LONGITUDE = '13.41';

    public function fetchWeatherData(string $startDate, string $endDate): WeatherApiResponse
    {
        $url = $this->buildUrl($startDate, $endDate);

        try {
            $response = $this->makeHttpRequest($url);
            
            if ($response === false) {
                return new WeatherApiResponse(
                    false,
                    null,
                    'Failed to fetch weather data from external service'
                );
            }

            $data = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return new WeatherApiResponse(
                    false,
                    null,
                    'Failed to parse JSON response from external service'
                );
            }

            if (!isset($data['hourly']['time']) || !isset($data['hourly']['temperature_2m'])) {
                return new WeatherApiResponse(
                    false,
                    null,
                    'Invalid response structure from external service'
                );
            }

            return new WeatherApiResponse(true, $data['hourly']);
            
        } catch (\Exception $e) {
            return new WeatherApiResponse(
                false,
                null,
                'Error fetching weather data: ' . $e->getMessage()
            );
        }
    }

    private function buildUrl(string $startDate, string $endDate): string
    {
        $params = http_build_query([
            'latitude' => self::LATITUDE,
            'longitude' => self::LONGITUDE,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'hourly' => 'temperature_2m'
        ]);

        return self::API_URL . '?' . $params;
    }

    private function makeHttpRequest(string $url)
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'header' => 'User-Agent: WeatherAPI/1.0'
            ]
        ]);

        return @file_get_contents($url, false, $context);
    }
}
