<?php

namespace App\Domain\User\Handlers;

use App\Models\User;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;

class DeleteUserHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $user = User::findOrFail($command->userId);

        $user->delete();

        CacheManager::clearUserCache($command->userId);

        return null;
    }
}
