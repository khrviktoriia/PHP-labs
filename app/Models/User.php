<?php

declare(strict_types=1);

namespace App\Models;

class User extends AbstractEntity
{
    public function __construct(
        string $id,
        string $createdAt,
        protected string $fullName,
        protected string $email
    ) {
        parent::__construct($id, $createdAt);
    }

    public function getDetails(): string
    {
        return "Клієнт #{$this->id}: {$this->fullName} ({$this->email}), реєстрація: {$this->createdAt}";
    }
}
