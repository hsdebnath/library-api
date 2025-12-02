<?php

namespace Tests\Feature;

use App\Enums\RentalStatus;
use App\Enums\UserRole;
use App\Models\Book;
use App\Models\BookRental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookRentalTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_rent_available_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create(['available_copies' => 5]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals', [
                'book_id' => $book->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'book', 'user', 'rented_at', 'due_date', 'status'],
            ]);

        $this->assertDatabaseHas('book_rentals', [
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => RentalStatus::Active->value,
        ]);

        // Check that available copies decreased
        $this->assertEquals(4, $book->fresh()->available_copies);
    }

    public function test_member_cannot_rent_unavailable_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create(['available_copies' => 0]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals', [
                'book_id' => $book->id,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'BOOK_UNAVAILABLE',
                'message' => 'Book is not available for rental.',
            ]);
    }

    public function test_member_cannot_rent_same_book_twice()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create(['available_copies' => 5]);

        // First rental
        BookRental::factory()->create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => RentalStatus::Active,
            'returned_at' => null,
        ]);

        // Try to rent again
        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals', [
                'book_id' => $book->id,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'DUPLICATE_RENTAL',
                'message' => 'You already have an active rental for this book.',
            ]);
    }

    public function test_member_cannot_exceed_max_active_rentals()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        // Create 5 active rentals (max limit)
        BookRental::factory()->count(5)->create([
            'user_id' => $member->id,
            'status' => RentalStatus::Active,
            'returned_at' => null,
        ]);

        $book = Book::factory()->create(['available_copies' => 5]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals', [
                'book_id' => $book->id,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'MAX_ACTIVE_RENTALS',
                'message' => 'You have reached the maximum of 5 active rentals.',
            ]);
    }

    public function test_member_can_view_their_rentals()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        BookRental::factory()->count(3)->create(['user_id' => $member->id]);

        $response = $this->actingAs($member, 'sanctum')
            ->getJson('/api/v1/rentals/my');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_member_can_return_rented_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create(['available_copies' => 4, 'total_copies' => 5]);

        $rental = BookRental::factory()->create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => RentalStatus::Active,
            'returned_at' => null,
        ]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson("/api/v1/rentals/{$rental->id}/return");

        $response->assertStatus(200);

        $this->assertDatabaseHas('book_rentals', [
            'id' => $rental->id,
            'status' => RentalStatus::Completed->value,
        ]);

        $this->assertNotNull($rental->fresh()->returned_at);

        // Check that available copies increased
        $this->assertEquals(5, $book->fresh()->available_copies);
    }

    public function test_member_can_extend_rental()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $rental = BookRental::factory()->create([
            'user_id' => $member->id,
            'status' => RentalStatus::Active,
            'extensions_count' => 0,
            'due_date' => now()->addDays(7),
            'returned_at' => null,
        ]);

        $originalDueDate = $rental->due_date;

        $response = $this->actingAs($member, 'sanctum')
            ->postJson("/api/v1/rentals/{$rental->id}/extend");

        $response->assertStatus(200);

        $rental->refresh();

        $this->assertEquals(1, $rental->extensions_count);
        $this->assertEquals(RentalStatus::Extended, $rental->status);
        $this->assertTrue($rental->due_date->greaterThan($originalDueDate));
    }

    public function test_member_cannot_extend_rental_more_than_twice()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $rental = BookRental::factory()->create([
            'user_id' => $member->id,
            'status' => RentalStatus::Extended,
            'extensions_count' => 2, // Max extensions
            'returned_at' => null,
        ]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson("/api/v1/rentals/{$rental->id}/extend");

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'MAX_EXTENSIONS_REACHED',
                'message' => 'Maximum number of extensions reached for this rental.',
            ]);
    }

    public function test_admin_can_view_all_rentals()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        BookRental::factory()->count(5)->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/rentals');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_member_cannot_view_all_rentals()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->getJson('/api/v1/rentals');

        $response->assertStatus(403);
    }

    public function test_member_can_view_rental_progress()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create(['available_copies' => 5]);

        // Create a rental
        $rental = BookRental::factory()->create([
            'user_id' => $member->id,
            'book_id' => $book->id,
            'status' => RentalStatus::Active,
            'rented_at' => now()->subDays(7), // 7 days ago
            'due_date' => now()->addDays(7),  // 7 days from now (14 day period, 50% complete)
        ]);

        $response = $this->actingAs($member, 'sanctum')
            ->getJson("/api/v1/rentals/{$rental->id}/progress");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'rental_id',
                    'book_title',
                    'reading_progress',
                    'rented_at',
                    'due_date',
                    'days_elapsed',
                    'total_days',
                    'status',
                    'is_overdue',
                ],
            ])
            ->assertJson([
                'data' => [
                    'rental_id' => $rental->id,
                    'book_title' => $book->title,
                    'reading_progress' => 50, // 7 days out of 14
                    'days_elapsed' => 7,
                    'total_days' => 14,
                    'status' => 'active',
                    'is_overdue' => false,
                ],
            ]);
    }

    public function test_cannot_return_non_existent_rental()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals/99999/return');

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'NOT_FOUND',
            ]);
    }

    public function test_cannot_extend_non_existent_rental()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals/99999/extend');

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'NOT_FOUND',
            ]);
    }

    public function test_cannot_rent_non_existent_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/rentals', [
                'book_id' => 99999,
            ]);

        // Validation catches this before the handler, so it returns 422
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['book_id']);
    }
}
