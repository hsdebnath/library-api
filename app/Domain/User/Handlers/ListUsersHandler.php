<?php

namespace App\Domain\User\Handlers;

use App\Models\User;
use App\Support\Contracts\QueryHandlerInterface;
use Illuminate\Support\Facades\Cache;

class ListUsersHandler implements QueryHandlerInterface
{
    private const CACHE_TTL = 300;

    public function handle(object $command): mixed
    {
        $cacheKey = $this->generateCacheKey($command);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($command) {
            $usersQuery = User::query();

            if ($command->role) {
                $usersQuery->where('role', $command->role);
            }

            if ($command->activeOnly !== null) {
                $usersQuery->where('is_active', $command->activeOnly);
            }

            return $usersQuery->latest()->paginate($command->perPage);
        });
    }

    private function generateCacheKey(object $command): string
    {
        return sprintf(
            'users:list:%s:%s:%s',
            $command->role ?? 'all',
            $command->activeOnly === null ? 'all' : ($command->activeOnly ? 'active' : 'inactive'),
            $command->perPage
        );
    }
}
