<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class CacheManager
{
    public static function clearBookCaches(): void
    {
        // Clear all book list caches
        Cache::flush(); // Simple approach - clear all cache patterns starting with 'books:'
    }

    public static function clearBookCache(int $bookId): void
    {
        Cache::forget("book:{$bookId}");
        self::clearBookCaches();
    }

    public static function clearRentalCaches(): void
    {
        // Clear all rental caches
        Cache::flush(); // Simple approach
    }

    public static function clearUserRentalCache(int $userId): void
    {
        Cache::forget("rentals:user:{$userId}");
        self::clearRentalCaches();
    }

    public static function clearUserCaches(): void
    {
        // Clear all user caches
        Cache::flush(); // Simple approach
    }

    public static function clearUserCache(int $userId): void
    {
        Cache::forget("user:{$userId}");
        self::clearUserCaches();
    }
}
