<?php

namespace App\Domain\User\Commands;

class DeleteUserCommand
{
    public function __construct(
        public readonly int $userId
    ) {}
}
