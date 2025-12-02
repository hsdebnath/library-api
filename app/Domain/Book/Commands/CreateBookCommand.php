<?php

namespace App\Domain\Book\Commands;

class CreateBookCommand
{
    public function __construct(
        public readonly string $isbn,
        public readonly string $title,
        public readonly string $author,
        public readonly ?string $genre,
        public readonly ?string $description,
        public readonly ?int $publishedYear,
        public readonly int $totalCopies,
        public readonly int $availableCopies
    ) {}
}
