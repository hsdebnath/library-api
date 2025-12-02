<?php

namespace App\Domain\Book\Handlers;

use App\Models\Book;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;

class UpdateBookHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $book = Book::findOrFail($command->bookId);

        $book->update($command->data);

        CacheManager::clearBookCache($command->bookId);

        return $book->fresh();
    }
}
