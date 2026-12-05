<?php

declare(strict_types=1);

namespace App\Tasks;

class Worker
{
    public function __construct(
        public readonly string $name,
        public readonly float $Base,
        public readonly int $PCount,
        public readonly float $PP
    ) {}

    public function calculateSalary(): float
    {
        return round($this->Base + ($this->PCount * 0.05 * $this->PP), 2);
    }
}
