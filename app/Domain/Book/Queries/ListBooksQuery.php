<?php

namespace App\Domain\Book\Queries;

class ListBooksQuery
{
    public function __construct(
        public readonly ?string $genre = null,
        public readonly ?string $author = null,
        public readonly ?string $search = null,
        public readonly ?bool $availableOnly = false,
        public readonly int $perPage = 15
    ) {}
}
