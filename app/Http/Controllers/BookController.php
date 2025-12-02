<?php

namespace App\Http\Controllers;

use App\Domain\Book\Commands\CreateBookCommand;
use App\Domain\Book\Commands\DeleteBookCommand;
use App\Domain\Book\Commands\UpdateBookCommand;
use App\Domain\Book\Queries\GetBookQuery;
use App\Domain\Book\Queries\ListBooksQuery;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Support\CommandBus;
use App\Support\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/books",
     *     tags={"Books"},
     *     summary="List all books",
     *
     *     @OA\Parameter(name="genre", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="author", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="search", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="available_only", in="query", @OA\Schema(type="boolean")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = new ListBooksQuery(
            genre: $request->query('genre'),
            author: $request->query('author'),
            search: $request->query('search'),
            availableOnly: $request->boolean('available_only'),
            perPage: $request->query('per_page', 15)
        );

        $books = $this->queryBus->dispatch($query);

        return response()->json(BookResource::collection($books)->response()->getData());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/books",
     *     tags={"Books"},
     *     summary="Create a new book (Admin only)",
     *     security={{"sanctum":{}}},
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"isbn","title","author","genre","published_year","total_copies","available_copies"},
     *
     *         @OA\Property(property="isbn", type="string"),
     *         @OA\Property(property="title", type="string"),
     *         @OA\Property(property="author", type="string"),
     *         @OA\Property(property="genre", type="string"),
     *         @OA\Property(property="description", type="string"),
     *         @OA\Property(property="published_year", type="integer"),
     *         @OA\Property(property="total_copies", type="integer"),
     *         @OA\Property(property="available_copies", type="integer")
     *     )),
     *
     *     @OA\Response(response=201, description="Created"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $command = new CreateBookCommand(
            isbn: $request->isbn,
            title: $request->title,
            author: $request->author,
            genre: $request->genre,
            description: $request->description,
            publishedYear: $request->published_year,
            totalCopies: $request->total_copies,
            availableCopies: $request->available_copies
        );

        $book = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Book created successfully',
            'data' => new BookResource($book),
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/books/{id}",
     *     tags={"Books"},
     *     summary="Get a specific book",
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $query = new GetBookQuery(bookId: $id);
        $book = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => new BookResource($book),
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/books/{id}",
     *     tags={"Books"},
     *     summary="Update a book (Admin only)",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *
     *         @OA\Property(property="isbn", type="string"),
     *         @OA\Property(property="title", type="string"),
     *         @OA\Property(property="author", type="string"),
     *         @OA\Property(property="genre", type="string"),
     *         @OA\Property(property="description", type="string"),
     *         @OA\Property(property="published_year", type="integer"),
     *         @OA\Property(property="total_copies", type="integer"),
     *         @OA\Property(property="available_copies", type="integer")
     *     )),
     *
     *     @OA\Response(response=200, description="Updated"),
     *     @OA\Response(response=404, description="Not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        $command = new UpdateBookCommand(
            bookId: $id,
            data: $request->validated()
        );

        $book = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Book updated successfully',
            'data' => new BookResource($book),
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/books/{id}",
     *     tags={"Books"},
     *     summary="Delete a book (Admin only)",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        $command = new DeleteBookCommand(bookId: $id);
        $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Book deleted successfully',
        ]);
    }
}
