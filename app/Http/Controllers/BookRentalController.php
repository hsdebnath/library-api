<?php

namespace App\Http\Controllers;

use App\Domain\BookRental\Commands\ExtendRentalCommand;
use App\Domain\BookRental\Commands\RentBookCommand;
use App\Domain\BookRental\Commands\ReturnBookCommand;
use App\Domain\BookRental\Queries\GetRentalQuery;
use App\Domain\BookRental\Queries\ListAllRentalsQuery;
use App\Domain\BookRental\Queries\ListUserRentalsQuery;
use App\Http\Requests\BookRental\RentBookRequest;
use App\Http\Resources\BookRentalResource;
use App\Support\CommandBus;
use App\Support\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookRentalController extends Controller
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus $queryBus
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/rentals",
     *     tags={"Rentals"},
     *     summary="List all rentals (Admin only)",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="user_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="book_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = new ListAllRentalsQuery(
            status: $request->query('status'),
            userId: $request->query('user_id'),
            bookId: $request->query('book_id'),
            perPage: $request->query('per_page', 15)
        );

        $rentals = $this->queryBus->dispatch($query);

        return response()->json(BookRentalResource::collection($rentals)->response()->getData());
    }

    /**
     * @OA\Get(
     *     path="/api/v1/rentals/my",
     *     tags={"Rentals"},
     *     summary="Get my rentals",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function myRentals(Request $request): JsonResponse
    {
        $query = new ListUserRentalsQuery(
            userId: auth()->id(),
            status: $request->query('status'),
            perPage: $request->query('per_page', 15)
        );

        $rentals = $this->queryBus->dispatch($query);

        return response()->json(BookRentalResource::collection($rentals)->response()->getData());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/rentals",
     *     tags={"Rentals"},
     *     summary="Rent a book",
     *     security={{"sanctum":{}}},
     *
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"book_id"},
     *
     *         @OA\Property(property="book_id", type="integer")
     *     )),
     *
     *     @OA\Response(response=201, description="Created"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(RentBookRequest $request): JsonResponse
    {
        $command = new RentBookCommand(
            userId: auth()->id(),
            bookId: $request->book_id
        );

        $rental = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Book rented successfully',
            'data' => new BookRentalResource($rental),
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/rentals/{id}",
     *     tags={"Rentals"},
     *     summary="Get rental details",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $query = new GetRentalQuery(rentalId: $id);
        $rental = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => new BookRentalResource($rental),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/rentals/{id}/progress",
     *     tags={"Rentals"},
     *     summary="Get rental reading progress",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function progress(int $id): JsonResponse
    {
        $query = new GetRentalQuery(rentalId: $id);
        $rental = $this->queryBus->dispatch($query);

        $businessRules = app(\App\Domain\BookRental\Services\RentalBusinessRules::class);
        $progress = $businessRules->calculateReadingProgress($rental);

        return response()->json([
            'data' => [
                'rental_id' => $rental->id,
                'book_title' => $rental->book->title,
                'reading_progress' => $progress,
                'rented_at' => $rental->rented_at->toISOString(),
                'due_date' => $rental->due_date->toISOString(),
                'days_elapsed' => (int) $rental->rented_at->diffInDays(now()),
                'total_days' => (int) $rental->rented_at->diffInDays($rental->due_date),
                'status' => $rental->status->value,
                'is_overdue' => $rental->isOverdue(),
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/rentals/{id}/return",
     *     tags={"Rentals"},
     *     summary="Return a book",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function return(int $id): JsonResponse
    {
        $command = new ReturnBookCommand(
            rentalId: $id,
            userId: auth()->id()
        );

        $rental = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Book returned successfully',
            'data' => new BookRentalResource($rental),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/rentals/{id}/extend",
     *     tags={"Rentals"},
     *     summary="Extend a rental",
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function extend(int $id): JsonResponse
    {
        $command = new ExtendRentalCommand(
            rentalId: $id,
            userId: auth()->id()
        );

        $rental = $this->commandBus->dispatch($command);

        return response()->json([
            'message' => 'Rental extended successfully',
            'data' => new BookRentalResource($rental),
        ]);
    }
}
