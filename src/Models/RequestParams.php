<?php

namespace WeatherApi\Models;

class RequestParams
{
    private int $from;
    private int $to;
    private int $groupHours;

    public function __construct(int $from, int $to, int $groupHours)
    {
        $this->from = $from;
        $this->to = $to;
        $this->groupHours = $groupHours;
    }

    public static function fromArray(array $data): self
    {
        $from = isset($data['from']) ? (int)$data['from'] : strtotime('today');
        $to = isset($data['to']) ? (int)$data['to'] : strtotime('tomorrow') - 1;
        $groupHours = isset($data['group_hours']) ? (int)$data['group_hours'] : 4;

        return new self($from, $to, $groupHours);
    }

    public function getFrom(): int
    {
        return $this->from;
    }

    public function getTo(): int
    {
        return $this->to;
    }

    public function getGroupHours(): int
    {
        return $this->groupHours;
    }
}
