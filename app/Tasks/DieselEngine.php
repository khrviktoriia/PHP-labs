<?php

declare(strict_types=1);

namespace App\Tasks;

class DieselEngine extends Engine
{
    public function startEngine(): string
    {
        return parent::getBaseSpec().': прогрів свічок розжарювання та запуск дизельного циклу.';
    }
}
