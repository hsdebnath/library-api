<?php

namespace App\Domain\Book\Handlers;

use App\Models\Book;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;

class CreateBookHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        $book = Book::create([
            'isbn' => $command->isbn,
            'title' => $command->title,
            'author' => $command->author,
            'genre' => $command->genre,
            'description' => $command->description,
            'published_year' => $command->publishedYear,
            'total_copies' => $command->totalCopies,
            'available_copies' => $command->availableCopies,
        ]);

        CacheManager::clearBookCaches();

        return $book;
    }
}
