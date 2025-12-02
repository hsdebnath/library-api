<?php

namespace App\Domain\Shared\Exceptions;

use Exception;

abstract class DomainException extends Exception
{
    public function getStatusCode(): int
    {
        return 400;
    }

    public function getErrorCode(): string
    {
        return 'DOMAIN_ERROR';
    }
}
