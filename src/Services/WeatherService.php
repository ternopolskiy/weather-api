<?php

namespace WeatherApi\Services;

use WeatherApi\Validators\IRequestValidator;
use WeatherApi\Clients\IWeatherApiClient;
use WeatherApi\Models\ApiResponse;
use WeatherApi\Models\RequestParams;

class WeatherService
{
    private IRequestValidator $validator;
    private IWeatherApiClient $apiClient;
    private IDateTimeConverter $dateConverter;
    private ITemperatureAggregator $aggregator;

    public function __construct(
        IRequestValidator $validator,
        IWeatherApiClient $apiClient,
        IDateTimeConverter $dateConverter,
        ITemperatureAggregator $aggregator
    ) {
        $this->validator = $validator;
        $this->apiClient = $apiClient;
        $this->dateConverter = $dateConverter;
        $this->aggregator = $aggregator;
    }

    public function processRequest(array $params): ApiResponse
    {
        $validationResult = $this->validator->validate($params);
        
        if (!$validationResult->isValid()) {
            return new ApiResponse(
                false,
                null,
                'Validation error: ' . implode(', ', $validationResult->getErrors())
            );
        }

        $requestParams = RequestParams::fromArray($params);
        
        $startDate = $this->dateConverter->unixToYmd($requestParams->getFrom());
        $endDate = $this->dateConverter->unixToYmd($requestParams->getTo());

        $weatherResponse = $this->apiClient->fetchWeatherData($startDate, $endDate);
        
        if (!$weatherResponse->isSuccess()) {
            return new ApiResponse(false, null, $weatherResponse->getError());
        }

        $aggregatedData = $this->aggregator->aggregate(
            $weatherResponse->getData(),
            $requestParams->getGroupHours()
        );

        $groups = array_map(function($group) {
            return $group->toArray();
        }, $aggregatedData->getGroups());

        $responseData = [
            'groups' => $groups,
            'overall' => $aggregatedData->getOverallStats()->toArray()
        ];

        return new ApiResponse(true, $responseData);
    }
}
