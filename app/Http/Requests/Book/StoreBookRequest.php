<?php

namespace App\Http\Requests\Book;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'isbn' => ['required', 'string', 'size:13', 'unique:books,isbn'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:'.date('Y')],
            'total_copies' => ['required', 'integer', 'min:1'],
            'available_copies' => ['required', 'integer', 'min:0', 'lte:total_copies'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'isbn.required' => 'The ISBN field is required.',
            'isbn.size' => 'The ISBN must be exactly 13 characters.',
            'isbn.unique' => 'This ISBN is already registered in the system.',
            'title.required' => 'The book title is required.',
            'title.max' => 'The title must not exceed 255 characters.',
            'author.required' => 'The author name is required.',
            'author.max' => 'The author name must not exceed 255 characters.',
            'genre.max' => 'The genre must not exceed 100 characters.',
            'published_year.integer' => 'The published year must be a valid number.',
            'published_year.min' => 'The published year must be at least 1000.',
            'published_year.max' => 'The published year cannot be in the future.',
            'total_copies.required' => 'The total copies field is required.',
            'total_copies.integer' => 'The total copies must be a valid number.',
            'total_copies.min' => 'The total copies must be at least 1.',
            'available_copies.required' => 'The available copies field is required.',
            'available_copies.integer' => 'The available copies must be a valid number.',
            'available_copies.min' => 'The available copies cannot be negative.',
            'available_copies.lte' => 'The available copies cannot exceed total copies.',
        ];
    }
}
