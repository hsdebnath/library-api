<?php

namespace App\Domain\Shared\Exceptions;

class MaxExtensionsReached extends DomainException
{
    public function __construct()
    {
        parent::__construct('Maximum number of extensions reached for this rental.');
    }

    public function getStatusCode(): int
    {
        return 400;
    }

    public function getErrorCode(): string
    {
        return 'MAX_EXTENSIONS_REACHED';
    }
}
