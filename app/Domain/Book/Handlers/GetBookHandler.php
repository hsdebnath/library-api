<?php

namespace App\Domain\Book\Handlers;

use App\Models\Book;
use App\Support\Contracts\QueryHandlerInterface;
use Illuminate\Support\Facades\Cache;

class GetBookHandler implements QueryHandlerInterface
{
    private const CACHE_TTL = 300;

    public function handle(object $command): mixed
    {
        return Cache::remember("book:{$command->bookId}", self::CACHE_TTL, function () use ($command) {
            return Book::findOrFail($command->bookId);
        });
    }
}
