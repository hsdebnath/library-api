<?php

namespace App\Domain\Shared\Exceptions;

class MaxActiveRentals extends DomainException
{
    public function __construct(int $maxRentals)
    {
        parent::__construct("You have reached the maximum of {$maxRentals} active rentals.");
    }

    public function getStatusCode(): int
    {
        return 400;
    }

    public function getErrorCode(): string
    {
        return 'MAX_ACTIVE_RENTALS';
    }
}
