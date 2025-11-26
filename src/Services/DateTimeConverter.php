<?php

namespace WeatherApi\Services;

use DateTime;

class DateTimeConverter implements IDateTimeConverter
{
    public function unixToYmd(int $timestamp): string
    {
        $date = new DateTime();
        $date->setTimestamp($timestamp);
        return $date->format('Y-m-d');
    }

    public function ymdToUnix(string $date): int
    {
        $dateTime = DateTime::createFromFormat('Y-m-d', $date);
        if ($dateTime === false) {
            throw new \InvalidArgumentException("Invalid date format: {$date}");
        }
        $dateTime->setTime(0, 0, 0);
        return $dateTime->getTimestamp();
    }
}
