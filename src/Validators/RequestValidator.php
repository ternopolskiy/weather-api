<?php

namespace WeatherApi\Validators;

use WeatherApi\Models\ValidationResult;

class RequestValidator implements IRequestValidator
{
    private const MAX_TIME_RANGE = 86400; // 24 часа в секундах
    private const MAX_GROUP_HOURS = 6;

    public function validate(array $params): ValidationResult
    {
        $errors = [];

        $from = $params['from'] ?? null;
        $to = $params['to'] ?? null;
        $groupHours = $params['group_hours'] ?? null;

        // Валидация from
        if ($from !== null && !$this->validateTimestamp($from)) {
            $errors[] = "Parameter 'from' must be a valid Unix timestamp";
        }

        // Валидация to
        if ($to !== null && !$this->validateTimestamp($to)) {
            $errors[] = "Parameter 'to' must be a valid Unix timestamp";
        }

        // Валидация временного диапазона
        if ($from !== null && $to !== null) {
            $fromInt = (int)$from;
            $toInt = (int)$to;
            
            if (!$this->validateTimeRange($fromInt, $toInt)) {
                $errors[] = "Time range must be positive and not exceed 24 hours";
            }
        }

        // Валидация group_hours
        if ($groupHours !== null && !$this->validateGroupHours($groupHours)) {
            $errors[] = "Parameter 'group_hours' must not exceed " . self::MAX_GROUP_HOURS;
        }

        return new ValidationResult(empty($errors), $errors);
    }

    private function validateTimestamp($value): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        $timestamp = (int)$value;
        
        // Проверка что timestamp в разумных пределах
        return $timestamp >= 0 && $timestamp <= 2147483647;
    }

    private function validateTimeRange(int $from, int $to): bool
    {
        $diff = $to - $from;
        
        return $diff > 0 && $diff <= self::MAX_TIME_RANGE;
    }

    private function validateGroupHours($value): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        $hours = (int)$value;
        
        return $hours > 0 && $hours <= self::MAX_GROUP_HOURS;
    }
}
