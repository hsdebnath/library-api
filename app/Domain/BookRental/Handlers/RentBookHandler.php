<?php

namespace App\Domain\BookRental\Handlers;

use App\Domain\BookRental\Services\RentalBusinessRules;
use App\Enums\RentalStatus;
use App\Models\Book;
use App\Models\BookRental;
use App\Models\User;
use App\Support\CacheManager;
use App\Support\Contracts\CommandHandlerInterface;
use Illuminate\Support\Facades\DB;

class RentBookHandler implements CommandHandlerInterface
{
    public function __construct(
        private RentalBusinessRules $businessRules
    ) {}

    public function handle(object $command): mixed
    {
        return DB::transaction(function () use ($command) {
            $user = User::findOrFail($command->userId);
            $book = Book::lockForUpdate()->findOrFail($command->bookId);

            $this->businessRules->validateRental($user, $book);

            $rental = BookRental::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'rented_at' => now(),
                'due_date' => $this->businessRules->calculateDueDate(),
                'extensions_count' => 0,
                'status' => RentalStatus::Active,
            ]);

            $book->decrement('available_copies');

            CacheManager::clearBookCache($book->id);
            CacheManager::clearRentalCaches();

            return $rental->load(['user', 'book']);
        });
    }
}
