<?php

namespace WeatherApi\Validators;

use WeatherApi\Models\ValidationResult;

interface IRequestValidator
{
    public function validate(array $params): ValidationResult;
}
