<?php

namespace App\Domain\Shared\Exceptions;

class DuplicateRental extends DomainException
{
    public function __construct()
    {
        parent::__construct('You already have an active rental for this book.');
    }

    public function getStatusCode(): int
    {
        return 400;
    }

    public function getErrorCode(): string
    {
        return 'DUPLICATE_RENTAL';
    }
}
