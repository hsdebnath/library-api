<?php

namespace App\Domain\Book\Handlers;

use App\Models\Book;
use App\Support\Contracts\QueryHandlerInterface;
use Illuminate\Support\Facades\Cache;

class ListBooksHandler implements QueryHandlerInterface
{
    private const CACHE_TTL = 300;

    public function handle(object $command): mixed
    {
        $cacheKey = $this->generateCacheKey($command);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($command) {
            $booksQuery = Book::query();

            if ($command->genre) {
                $booksQuery->byGenre($command->genre);
            }

            if ($command->author) {
                $booksQuery->byAuthor($command->author);
            }

            if ($command->search) {
                $booksQuery->searchTitle($command->search);
            }

            if ($command->availableOnly) {
                $booksQuery->available();
            }

            return $booksQuery->paginate($command->perPage);
        });
    }

    private function generateCacheKey(object $command): string
    {
        return sprintf(
            'books:list:%s:%s:%s:%s:%s',
            $command->genre ?? 'all',
            $command->author ?? 'all',
            $command->search ?? 'all',
            $command->availableOnly ? 'available' : 'all',
            $command->perPage
        );
    }
}
