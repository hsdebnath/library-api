<?php

namespace App\Domain\BookRental\Handlers;

use App\Models\BookRental;
use App\Support\Contracts\QueryHandlerInterface;

class GetRentalHandler implements QueryHandlerInterface
{
    public function handle(object $command): mixed
    {
        return BookRental::with(['user', 'book'])->findOrFail($command->rentalId);
    }
}
