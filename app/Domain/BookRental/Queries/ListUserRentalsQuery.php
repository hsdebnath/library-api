<?php

namespace App\Domain\BookRental\Queries;

class ListUserRentalsQuery
{
    public function __construct(
        public readonly int $userId,
        public readonly ?string $status = null,
        public readonly int $perPage = 15
    ) {}
}
