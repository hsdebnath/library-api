<?php

namespace Tests\Unit;

use App\Domain\BookRental\Services\RentalBusinessRules;
use App\Domain\Shared\Exceptions\BookUnavailable;
use App\Domain\Shared\Exceptions\DuplicateRental;
use App\Domain\Shared\Exceptions\MaxActiveRentals;
use App\Domain\Shared\Exceptions\MaxExtensionsReached;
use App\Enums\RentalStatus;
use App\Models\Book;
use App\Models\BookRental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    private RentalBusinessRules $businessRules;

    protected function setUp(): void
    {
        parent::setUp();
        $this->businessRules = new RentalBusinessRules();
    }

    public function test_it_validates_book_availability()
    {
        $book = Book::factory()->create(['available_copies' => 0]);
        $user = User::factory()->create();

        $this->expectException(BookUnavailable::class);
        $this->businessRules->validateRental($user, $book);
    }

    public function test_it_prevents_duplicate_active_rentals()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        BookRental::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => RentalStatus::Active,
            'returned_at' => null,
        ]);

        $this->expectException(DuplicateRental::class);
        $this->businessRules->validateRental($user, $book);
    }

    public function test_it_enforces_max_active_rentals_limit()
    {
        $user = User::factory()->create();

        // Create 5 active rentals (max limit)
        BookRental::factory()->count(5)->create([
            'user_id' => $user->id,
            'status' => RentalStatus::Active,
            'returned_at' => null,
        ]);

        $book = Book::factory()->create();

        $this->expectException(MaxActiveRentals::class);
        $this->businessRules->validateRental($user, $book);
    }

    public function test_it_allows_rental_when_under_max_limit()
    {
        $user = User::factory()->create();

        // Create 4 active rentals (under max limit)
        BookRental::factory()->count(4)->create([
            'user_id' => $user->id,
            'status' => RentalStatus::Active,
            'returned_at' => null,
        ]);

        $book = Book::factory()->create();

        // Should not throw exception
        $this->businessRules->validateRental($user, $book);
        $this->assertTrue(true);
    }

    public function test_it_prevents_extension_when_max_reached()
    {
        $rental = BookRental::factory()->create([
            'extensions_count' => 2, // Max extensions
            'status' => RentalStatus::Extended,
        ]);

        $this->expectException(MaxExtensionsReached::class);
        $this->businessRules->validateExtension($rental);
    }

    public function test_it_allows_extension_when_under_max()
    {
        $rental = BookRental::factory()->create([
            'extensions_count' => 1,
            'status' => RentalStatus::Active,
        ]);

        // Should not throw exception
        $this->businessRules->validateExtension($rental);
        $this->assertTrue(true);
    }

    public function test_it_calculates_correct_due_date()
    {
        $dueDate = $this->businessRules->calculateDueDate();

        $expectedDate = now()->addDays(RentalBusinessRules::RENTAL_PERIOD_DAYS);

        $this->assertEquals(
            $expectedDate->format('Y-m-d'),
            $dueDate->format('Y-m-d')
        );
    }

    public function test_it_calculates_correct_extended_due_date()
    {
        $currentDueDate = now()->addDays(5);

        $newDueDate = $this->businessRules->calculateExtendedDueDate($currentDueDate);

        $expectedDate = (clone $currentDueDate)->addDays(RentalBusinessRules::EXTENSION_PERIOD_DAYS);

        $this->assertEquals(
            $expectedDate->format('Y-m-d'),
            $newDueDate->format('Y-m-d')
        );
    }

    public function test_it_calculates_reading_progress_correctly()
    {
        $rental = BookRental::factory()->create([
            'rented_at' => now()->subDays(7), // 7 days ago
            'due_date' => now()->addDays(7),  // 7 days from now
            'returned_at' => null,
        ]);

        $progress = $this->businessRules->calculateReadingProgress($rental);

        // 7 days out of 14 days = 50%
        $this->assertEquals(50, $progress);
    }

    public function test_it_determines_overdue_status_correctly()
    {
        $overdueRental = BookRental::factory()->create([
            'due_date' => now()->subDays(1),
            'returned_at' => null,
        ]);

        $status = $this->businessRules->determineStatus($overdueRental);

        $this->assertEquals(RentalStatus::Overdue, $status);
    }
}
