<?php

namespace App\Domain\Shared\Exceptions;

class BookUnavailable extends DomainException
{
    public function __construct()
    {
        parent::__construct('Book is not available for rental.');
    }

    public function getStatusCode(): int
    {
        return 400;
    }

    public function getErrorCode(): string
    {
        return 'BOOK_UNAVAILABLE';
    }
}
