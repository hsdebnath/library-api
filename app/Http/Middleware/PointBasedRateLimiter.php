<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PointBasedRateLimiter
{
    private const POINT_COSTS = [
        'read' => 1,
        'write' => 5,
        'auth' => 3,
        'search' => 2,
    ];

    private const MAX_POINTS_PER_MINUTE = 100;

    public function __construct(
        private RateLimiter $limiter
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $key = $this->resolveRequestSignature($request);
        $points = $this->calculatePoints($request);
        $maxPoints = self::MAX_POINTS_PER_MINUTE;

        $currentPoints = $this->limiter->attempts($key);

        if ($currentPoints + $points > $maxPoints) {
            $retryAfter = $this->limiter->availableIn($key);

            return response()->json([
                'message' => 'Too many requests. Please slow down.',
                'retry_after' => $retryAfter,
                'points_used' => $currentPoints,
                'points_limit' => $maxPoints,
            ], 429);
        }

        $this->limiter->hit($key, 60);

        for ($i = 1; $i < $points; $i++) {
            $this->limiter->hit($key, 60);
        }

        $response = $next($request);

        $response->headers->set('X-RateLimit-Limit', $maxPoints);
        $response->headers->set('X-RateLimit-Remaining', max(0, $maxPoints - ($currentPoints + $points)));
        $response->headers->set('X-RateLimit-Points-Cost', $points);

        return $response;
    }

    private function resolveRequestSignature(Request $request): string
    {
        if ($user = $request->user()) {
            return 'rate-limit:user:'.$user->id;
        }

        return 'rate-limit:ip:'.$request->ip();
    }

    private function calculatePoints(Request $request): int
    {
        if (str_contains($request->path(), 'auth')) {
            return self::POINT_COSTS['auth'];
        }

        if ($request->method() === 'GET' && count($request->query()) > 0) {
            return self::POINT_COSTS['search'];
        }

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return self::POINT_COSTS['write'];
        }

        return self::POINT_COSTS['read'];
    }
}
