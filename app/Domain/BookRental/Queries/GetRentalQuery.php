<?php

namespace App\Domain\BookRental\Queries;

class GetRentalQuery
{
    public function __construct(
        public readonly int $rentalId
    ) {}
}
