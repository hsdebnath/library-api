<?php

namespace App\Domain\Book\Commands;

class DeleteBookCommand
{
    public function __construct(
        public readonly int $bookId
    ) {}
}
