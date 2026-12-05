<?php

declare(strict_types=1);

namespace App\Tasks;

class TurbojetEngine extends Engine
{
    public function startEngine(): string
    {
        return parent::getBaseSpec().': розкрутка турбіни, подача авіапалива та вихід на реактивну тягу!';
    }
}
