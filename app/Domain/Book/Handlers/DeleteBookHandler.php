<?php

namespace App\Domain\Book\Handlers;

use App\Models\Book;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;

class DeleteBookHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $book = Book::findOrFail($command->bookId);

        $book->delete();

        CacheManager::clearBookCache($command->bookId);

        return null;
    }
}
