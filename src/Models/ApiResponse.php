<?php

namespace WeatherApi\Models;

class ApiResponse
{
    private bool $success;
    private ?array $data;
    private ?string $error;
    private int $timestamp;

    public function __construct(bool $success, ?array $data = null, ?string $error = null)
    {
        $this->success = $success;
        $this->data = $data;
        $this->error = $error;
        $this->timestamp = time();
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

    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    public function toJson(): string
    {
        $response = [
            'success' => $this->success,
            'timestamp' => $this->timestamp
        ];

        if ($this->success && $this->data !== null) {
            $response['data'] = $this->data;
        }

        if (!$this->success && $this->error !== null) {
            $response['error'] = $this->error;
        }

        return json_encode($response);
    }
}
