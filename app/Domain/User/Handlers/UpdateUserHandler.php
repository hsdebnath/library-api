<?php

namespace App\Domain\User\Handlers;

use App\Models\User;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Support\Facades\Hash;

class UpdateUserHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $user = User::findOrFail($command->userId);

        $data = $command->data;

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        CacheManager::clearUserCache($command->userId);

        return $user->fresh();
    }
}
