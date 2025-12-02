<?php

namespace App\Support;

use InvalidArgumentException;

final class QueryBus
{
    /**
     * Create a new query bus instance.
     */
    public function __construct(
        private array $handlers = []
    ) {}

    /**
     * Dispatch a query to its handler.
     *
     *
     * @throws InvalidArgumentException
     */
    public function dispatch(object $query): mixed
    {
        $queryClass = get_class($query);

        if (! isset($this->handlers[$queryClass])) {
            throw new InvalidArgumentException(
                "No handler registered for query: {$queryClass}"
            );
        }

        $handlerClass = $this->handlers[$queryClass];
        $handler = app($handlerClass);

        return $handler->handle($query);
    }

    /**
     * Register a query handler.
     */
    public function register(string $query, string $handler): void
    {
        $this->handlers[$query] = $handler;
    }

    /**
     * Get all registered handlers.
     */
    public function getHandlers(): array
    {
        return $this->handlers;
    }
}
