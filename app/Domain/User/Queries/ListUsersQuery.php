<?php

namespace App\Domain\User\Queries;

class ListUsersQuery
{
    public function __construct(
        public readonly ?string $role = null,
        public readonly ?bool $activeOnly = null,
        public readonly int $perPage = 15
    ) {}
}
