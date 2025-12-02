<?php

namespace App\Domain\Book\Commands;

class UpdateBookCommand
{
    public function __construct(
        public readonly int $bookId,
        public readonly array $data
    ) {}
}
