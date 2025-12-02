<?php

namespace App\Domain\Auth\Commands;

class ChangePasswordCommand
{
    public function __construct(
        public readonly object $user,
        public readonly string $currentPassword,
        public readonly string $newPassword
    ) {}
}
