<?php

namespace App\Domain\BookRental\Handlers;

use App\Domain\BookRental\Services\RentalBusinessRules;
use App\Enums\RentalStatus;
use App\Models\BookRental;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Auth\Access\AuthorizationException;

class ExtendRentalHandler implements CommandHandlerInterface
{
    public function __construct(
        private RentalBusinessRules $businessRules
    ) {}

    public function handle(object $command): mixed
    {
        $rental = BookRental::with(['user', 'book'])->findOrFail($command->rentalId);

        if ($rental->user_id !== $command->userId) {
            throw new AuthorizationException('You are not authorized to extend this rental.');
        }

        $this->businessRules->validateExtension($rental);

        $rental->update([
            'due_date' => $this->businessRules->calculateExtendedDueDate($rental->due_date),
            'extensions_count' => $rental->extensions_count + 1,
            'status' => RentalStatus::Extended,
        ]);

        CacheManager::clearRentalCaches();

        return $rental->fresh(['user', 'book']);
    }
}
