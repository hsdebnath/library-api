<?php

namespace App\Http\Resources;

use App\Domain\BookRental\Services\RentalBusinessRules;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookRentalResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $businessRules = app(RentalBusinessRules::class);

        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'book' => new BookResource($this->whenLoaded('book')),
            'rented_at' => $this->rented_at->toISOString(),
            'due_date' => $this->due_date->toISOString(),
            'returned_at' => $this->returned_at?->toISOString(),
            'extensions_count' => $this->extensions_count,
            'status' => $this->status->value,
            'is_overdue' => $this->isOverdue(),
            'can_extend' => $this->canExtend(),
            'reading_progress' => $businessRules->calculateReadingProgress($this->resource),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
