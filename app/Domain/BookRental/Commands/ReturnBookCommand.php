<?php

namespace App\Domain\BookRental\Commands;

class ReturnBookCommand
{
    public function __construct(
        public readonly int $rentalId,
        public readonly int $userId
    ) {}
}
