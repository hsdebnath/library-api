<?php

namespace App\Domain\BookRental\Handlers;

use App\Enums\RentalStatus;
use App\Models\BookRental;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class ReturnBookHandler implements CommandHandlerInterface
{
    public function handle(object $command): mixed
    {
        return DB::transaction(function () use ($command) {
            $rental = BookRental::with('book')->findOrFail($command->rentalId);

            if ($rental->user_id !== $command->userId) {
                throw new AuthorizationException('You are not authorized to return this rental.');
            }

            if ($rental->isCompleted()) {
                throw new ModelNotFoundException('This rental has already been returned.');
            }

            $rental->update([
                'returned_at' => now(),
                'status' => RentalStatus::Completed,
            ]);

            $rental->book->increment('available_copies');

            CacheManager::clearBookCache($rental->book_id);
            CacheManager::clearRentalCaches();

            return $rental->fresh(['user', 'book']);
        });
    }
}
