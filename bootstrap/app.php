<?php

use App\Domain\Shared\Exceptions\DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'rate.limit.points' => \App\Http\Middleware\PointBasedRateLimiter::class,
        ]);

        // Apply rate limiting to API routes
        $middleware->api(append: [
            \App\Http\Middleware\PointBasedRateLimiter::class,
        ]);

        // Disable redirect for unauthenticated requests (API-only app)
        // Return null to prevent redirects and let exception handler return JSON
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle domain exceptions
        $exceptions->render(function (DomainException $e, Request $request) {
            return response()->json([
                'error' => $e->getErrorCode(),
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        });

        // Handle validation exceptions
        $exceptions->render(function (ValidationException $e, Request $request) {
            return response()->json([
                'error' => 'VALIDATION_ERROR',
                'message' => 'The given data was invalid.',
                'errors' => $e->errors(),
            ], 422);
        });

        // Handle authentication exceptions
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return response()->json([
                'error' => 'UNAUTHENTICATED',
                'message' => 'Unauthenticated.',
            ], 401);
        });

        // Handle authorization exceptions (e.g., from FormRequest authorize())
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            return response()->json([
                'error' => 'FORBIDDEN',
                'message' => 'You do not have permission to perform this action.',
            ], 403);
        });

        // Handle model not found exceptions
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            return response()->json([
                'error' => 'NOT_FOUND',
                'message' => 'Resource not found.',
            ], 404);
        });

        // Handle not found HTTP exceptions
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return response()->json([
                'error' => 'NOT_FOUND',
                'message' => 'The requested resource was not found.',
            ], 404);
        });

        // Handle other HTTP exceptions
        $exceptions->render(function (HttpException $e, Request $request) {
            return response()->json([
                'error' => 'HTTP_ERROR',
                'message' => $e->getMessage() ?: 'An error occurred.',
            ], $e->getStatusCode());
        });

        // Handle TypeError (e.g., type mismatches in exception constructors)
        $exceptions->render(function (\TypeError $e, Request $request) {
            // Log the error for debugging
            \Log::error('TypeError occurred', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'error' => 'BAD_REQUEST',
                'message' => 'Invalid request parameters.',
            ], 400);
        });

        // Handle all other exceptions (fallback)
        $exceptions->render(function (\Throwable $e, Request $request) {
            // Log the error for debugging
            \Log::error('Unhandled exception', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Only return detailed error in debug mode
            if (config('app.debug')) {
                return response()->json([
                    'error' => 'SERVER_ERROR',
                    'message' => $e->getMessage(),
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTrace(),
                ], 500);
            }

            return response()->json([
                'error' => 'SERVER_ERROR',
                'message' => 'An unexpected error occurred.',
            ], 500);
        });
    })->create();
