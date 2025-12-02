<?php

namespace App\Domain\BookRental\Queries;

class ListAllRentalsQuery
{
    public function __construct(
        public readonly ?string $status = null,
        public readonly ?int $userId = null,
        public readonly ?int $bookId = null,
        public readonly int $perPage = 15
    ) {}
}
