<?php

namespace App\Domain\Auth\Handlers;

use App\Models\User;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $user = User::where('email', $command->email)->first();

        if (! $user || ! Hash::check($command->password, $user->password)) {
            throw ValidationException::withMessages(['email' => 'Invalid email or password.']);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages(['email' => 'Your account has been deactivated.']);
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
