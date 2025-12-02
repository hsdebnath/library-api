<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'isbn',
        'title',
        'author',
        'genre',
        'description',
        'published_year',
        'total_copies',
        'available_copies',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'total_copies' => 'integer',
            'available_copies' => 'integer',
        ];
    }

    /**
     * Get the rentals for the book.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(BookRental::class);
    }

    /**
     * Check if book is available for rental.
     */
    public function isAvailable(): bool
    {
        return $this->available_copies > 0;
    }

    /**
     * Scope a query to only include available books.
     */
    public function scopeAvailable($query)
    {
        return $query->where('available_copies', '>', 0);
    }

    /**
     * Scope a query to filter by genre.
     */
    public function scopeByGenre($query, string $genre)
    {
        return $query->where('genre', $genre);
    }

    /**
     * Scope a query to filter by author.
     */
    public function scopeByAuthor($query, string $author)
    {
        return $query->where('author', 'like', "%{$author}%");
    }

    /**
     * Scope a query to search by title.
     */
    public function scopeSearchTitle($query, string $title)
    {
        return $query->where('title', 'like', "%{$title}%");
    }
}
