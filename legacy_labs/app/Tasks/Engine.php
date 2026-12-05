<?php

declare(strict_types=1);

namespace App\Tasks;

abstract class Engine
{
    public function __construct(
        protected string $model,
        protected int $powerHp
    ) {}

    abstract public function startEngine(): string;

    protected function getBaseSpec(): string
    {
        return "Двигун {$this->model} ({$this->powerHp} к.с.)";
    }
}
