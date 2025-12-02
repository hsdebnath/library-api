<?php

namespace App\Domain\User\Commands;

class UpdateUserCommand
{
    public function __construct(
        public readonly int $userId,
        public readonly array $data
    ) {}
}
