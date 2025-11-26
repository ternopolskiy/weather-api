<?php

namespace WeatherApi\Models;

class WeatherApiResponse
{
    private bool $success;
    private ?array $data;
    private ?string $error;

    public function __construct(bool $success, ?array $data = null, ?string $error = null)
    {
        $this->success = $success;
        $this->data = $data;
        $this->error = $error;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
