<?php

namespace App\Domain\BookRental\Handlers;

use App\Models\BookRental;
use App\Support\Contracts\QueryHandlerInterface;

class ListAllRentalsHandler implements QueryHandlerInterface
{
    public function handle(object $command): mixed
    {
        $rentalsQuery = BookRental::with(['user', 'book']);

        if ($command->status) {
            $rentalsQuery->where('status', $command->status);
        }

        if ($command->userId) {
            $rentalsQuery->forUser($command->userId);
        }

        if ($command->bookId) {
            $rentalsQuery->forBook($command->bookId);
        }

        return $rentalsQuery->latest()->paginate($command->perPage);
    }
}
