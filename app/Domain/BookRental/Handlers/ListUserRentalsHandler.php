<?php

namespace App\Domain\BookRental\Handlers;

use App\Models\BookRental;
use App\Support\Contracts\QueryHandlerInterface;

class ListUserRentalsHandler implements QueryHandlerInterface
{
    public function handle(object $command): mixed
    {
        $rentalsQuery = BookRental::with(['book'])
            ->forUser($command->userId);

        if ($command->status) {
            $rentalsQuery->where('status', $command->status);
        }

        return $rentalsQuery->latest()->paginate($command->perPage);
    }
}
