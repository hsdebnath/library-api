<?php

namespace App\Domain\Auth\Commands;

use App\Models\User;

class LogoutCommand
{
    public function __construct(
        public readonly User $user
    ) {}
}
