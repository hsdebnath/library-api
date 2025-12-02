<?php

namespace App\Models;

use App\Enums\RentalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookRental extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'book_id',
        'rented_at',
        'due_date',
        'extensions_count',
        'returned_at',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'rented_at' => 'datetime',
            'due_date' => 'datetime',
            'returned_at' => 'datetime',
            'extensions_count' => 'integer',
            'status' => RentalStatus::class,
        ];
    }

    /**
     * Get the user that owns the rental.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book that is rented.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Check if rental is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === RentalStatus::Overdue
            || ($this->status === RentalStatus::Active && $this->due_date->isPast());
    }

    /**
     * Check if rental is active (active or extended status).
     */
    public function isActive(): bool
    {
        return in_array($this->status, [RentalStatus::Active, RentalStatus::Extended]);
    }

    /**
     * Check if rental is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === RentalStatus::Completed;
    }

    /**
     * Check if rental can be extended.
     */
    public function canExtend(): bool
    {
        return in_array($this->status, [RentalStatus::Active, RentalStatus::Extended])
            && $this->extensions_count < 2;
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [RentalStatus::Active->value, RentalStatus::Extended->value]);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForBook($query, int $bookId)
    {
        return $query->where('book_id', $bookId);
    }
}
