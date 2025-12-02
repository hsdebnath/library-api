<?php

namespace App\Domain\BookRental\Services;

use App\Domain\Shared\Exceptions\BookUnavailable;
use App\Domain\Shared\Exceptions\DuplicateRental;
use App\Domain\Shared\Exceptions\MaxActiveRentals;
use App\Domain\Shared\Exceptions\MaxExtensionsReached;
use App\Enums\RentalStatus;
use App\Models\Book;
use App\Models\BookRental;
use App\Models\User;

class RentalBusinessRules
{
    public const MAX_ACTIVE_RENTALS = 5;

    public const RENTAL_PERIOD_DAYS = 14;

    public const EXTENSION_PERIOD_DAYS = 7;

    public const MAX_EXTENSIONS = 2;

    public function validateRental(User $user, Book $book): void
    {
        if (! $book->isAvailable()) {
            throw new BookUnavailable();
        }

        $existingRental = BookRental::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->active()
            ->first();

        if ($existingRental) {
            throw new DuplicateRental();
        }

        $activeRentalsCount = BookRental::where('user_id', $user->id)
            ->active()
            ->count();

        if ($activeRentalsCount >= self::MAX_ACTIVE_RENTALS) {
            throw new MaxActiveRentals(self::MAX_ACTIVE_RENTALS);
        }
    }

    public function validateExtension(BookRental $rental): void
    {
        if (! $rental->canExtend()) {
            throw new MaxExtensionsReached();
        }
    }

    public function calculateDueDate(): \DateTime
    {
        return now()->addDays(self::RENTAL_PERIOD_DAYS)->toDateTime();
    }

    public function calculateExtendedDueDate(\DateTimeInterface $currentDueDate): \DateTime
    {
        return (clone $currentDueDate)->modify('+'.self::EXTENSION_PERIOD_DAYS.' days');
    }

    /**
     * Calculate reading progress based on time elapsed.
     */
    public function calculateReadingProgress(BookRental $rental): int
    {
        if ($rental->isCompleted()) {
            return 100;
        }

        $totalDays = $rental->rented_at->diffInDays($rental->due_date);
        $elapsedDays = $rental->rented_at->diffInDays(now());

        if ($elapsedDays >= $totalDays) {
            return 100;
        }

        return (int) min(100, ($elapsedDays / $totalDays) * 100);
    }

    /**
     * Determine rental status based on current state.
     */
    public function determineStatus(BookRental $rental): RentalStatus
    {
        if ($rental->returned_at) {
            return RentalStatus::Completed;
        }

        if ($rental->due_date->isPast()) {
            return RentalStatus::Overdue;
        }

        if ($rental->extensions_count > 0) {
            return RentalStatus::Extended;
        }

        return RentalStatus::Active;
    }
}
