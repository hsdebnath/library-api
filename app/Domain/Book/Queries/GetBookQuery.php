<?php

namespace App\Domain\Book\Queries;

class GetBookQuery
{
    public function __construct(
        public readonly int $bookId
    ) {}
}
