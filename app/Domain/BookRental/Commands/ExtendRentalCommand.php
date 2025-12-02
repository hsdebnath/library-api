<?php

namespace App\Domain\BookRental\Commands;

class ExtendRentalCommand
{
    public function __construct(
        public readonly int $rentalId,
        public readonly int $userId
    ) {}
}
