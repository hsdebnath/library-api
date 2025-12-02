<?php

namespace App\Domain\User\Queries;

class GetUserQuery
{
    public function __construct(
        public readonly int $userId
    ) {}
}
