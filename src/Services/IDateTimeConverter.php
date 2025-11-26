<?php

namespace WeatherApi\Services;

interface IDateTimeConverter
{
    public function unixToYmd(int $timestamp): string;
    
    public function ymdToUnix(string $date): int;
}
