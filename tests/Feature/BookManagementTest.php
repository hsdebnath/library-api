<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_book()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/books', [
                'isbn' => '9781234567890',
                'title' => 'Test Book',
                'author' => 'Test Author',
                'genre' => 'Fiction',
                'description' => 'Test description',
                'published_year' => 2024,
                'total_copies' => 5,
                'available_copies' => 5,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'isbn', 'title', 'author'],
            ]);

        $this->assertDatabaseHas('books', [
            'isbn' => '9781234567890',
            'title' => 'Test Book',
        ]);
    }

    public function test_member_cannot_create_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/books', [
                'isbn' => '9781234567890',
                'title' => 'Test Book',
                'author' => 'Test Author',
                'total_copies' => 5,
            ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_book()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $book = Book::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/books/{$book->id}", [
                'title' => 'Updated Title',
                'author' => $book->author,
                'total_copies' => $book->total_copies,
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_member_cannot_update_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create();

        $response = $this->actingAs($member, 'sanctum')
            ->putJson("/api/v1/books/{$book->id}", [
                'title' => 'Unauthorized Update',
                'author' => $book->author,
                'total_copies' => $book->total_copies,
            ]);

        $response->assertStatus(403);

        // Ensure book was not updated
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title, // original title
        ]);
    }

    public function test_admin_can_delete_book()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $book = Book::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/books/{$book->id}");

        $response->assertStatus(200);

        $this->assertSoftDeleted('books', [
            'id' => $book->id,
        ]);
    }

    public function test_member_cannot_delete_book()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $book = Book::factory()->create();

        $response = $this->actingAs($member, 'sanctum')
            ->deleteJson("/api/v1/books/{$book->id}");

        $response->assertStatus(403);

        // Ensure book was NOT deleted
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
        ]);
    }

    public function test_book_creation_validates_isbn_format()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/books', [
                'isbn' => '123', // Invalid ISBN
                'title' => 'Test Book',
                'author' => 'Test Author',
                'total_copies' => 5,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['isbn']);
    }

    public function test_book_creation_requires_unique_isbn()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $existingBook = Book::factory()->create(['isbn' => '9781234567890']);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/books', [
                'isbn' => '9781234567890',
                'title' => 'Test Book',
                'author' => 'Test Author',
                'total_copies' => 5,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['isbn']);
    }
}
