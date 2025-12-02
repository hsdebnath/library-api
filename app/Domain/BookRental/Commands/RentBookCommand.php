<?php

namespace App\Domain\BookRental\Commands;

class RentBookCommand
{
    public function __construct(
        public readonly int $userId,
        public readonly int $bookId
    ) {}
}
