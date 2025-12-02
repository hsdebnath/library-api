<?php

namespace App\Domain\User\Handlers;

use App\Models\User;
use App\Support\Contracts\QueryHandlerInterface;
use Illuminate\Support\Facades\Cache;

class GetUserHandler implements QueryHandlerInterface
{
    private const CACHE_TTL = 300;

    public function handle(object $command): mixed
    {
        return Cache::remember("user:{$command->userId}", self::CACHE_TTL, function () use ($command) {
            return User::findOrFail($command->userId);
        });
    }
}
