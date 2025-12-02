<?php

namespace App\Support\Contracts;

interface QueryHandlerInterface
{
    /**
     * Handle the query.
     */
    public function handle(object $query): mixed;
}
