<?php

namespace App\Domain\Auth\Handlers;

use App\Support\Contracts\CommandHandlerInterface;

class LogoutHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        // Revoke current token
        $token = $command->user->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        return null;
    }
}
