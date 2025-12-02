<?php

namespace App\Domain\Auth\Handlers;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Support\Facades\Hash;

class RegisterHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $user = User::create([
            'name' => $command->name,
            'email' => $command->email,
            'password' => Hash::make($command->password),
            'role' => UserRole::Member,
            'is_active' => true,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
