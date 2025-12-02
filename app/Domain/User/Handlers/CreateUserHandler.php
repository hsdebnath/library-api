<?php

namespace App\Domain\User\Handlers;

use App\Models\User;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Support\Facades\Hash;

class CreateUserHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $user = User::create([
            'name' => $command->name,
            'email' => $command->email,
            'password' => Hash::make($command->password),
            'role' => $command->role,
            'is_active' => true,
        ]);

        CacheManager::clearUserCaches();

        return $user;
    }
}
