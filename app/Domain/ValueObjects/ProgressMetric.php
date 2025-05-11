<?php

namespace App\Domain\ValueObjects;

class ProgressMetric
{
    private float $value;
    private \DateTimeImmutable $measuredAt;
    private string $metricType;
    private ?string $description;

    public function __construct(
        float $value,
        string $metricType,
        \DateTimeImmutable $measuredAt = null,
        ?string $description = null
    ) {
        $this->value = $value;
        $this->metricType = $metricType;
        $this->measuredAt = $measuredAt ?? new \DateTimeImmutable();
        $this->description = $description;
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function getMetricType(): string
    {
        return $this->metricType;
    }

    public function getMeasuredAt(): \DateTimeImmutable
    {
        return $this->measuredAt;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['value'],
            $data['metricType'],
            isset($data['measuredAt']) ? new \DateTimeImmutable($data['measuredAt']) : null,
            $data['description'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'metricType' => $this->metricType,
            'measuredAt' => $this->measuredAt->format('Y-m-d H:i:s'),
            'description' => $this->description,
        ];
    }
}
