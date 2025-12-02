<?php

namespace App\Domain\Auth\Handlers;

use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ChangePasswordHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        // Verify current password
        if (! Hash::check($command->currentPassword, $command->user->password)) {
            throw ValidationException::withMessages(['current_password' => 'Current password is incorrect.']);
        }

        // Update password
        $command->user->password = Hash::make($command->newPassword);
        $command->user->save();

        // Revoke all existing tokens for security
        $command->user->tokens()->delete();

        // Create new token
        $token = $command->user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $command->user,
            'token' => $token,
        ];
    }
}
