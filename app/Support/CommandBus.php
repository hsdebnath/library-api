<?php

namespace App\Support;

use InvalidArgumentException;

final class CommandBus
{
    /**
     * Create a new command bus instance.
     */
    public function __construct(
        private array $handlers = []
    ) {}

    /**
     * Dispatch a command to its handler.
     *
     *
     * @throws InvalidArgumentException
     */
    public function dispatch(object $command): mixed
    {
        $commandClass = get_class($command);

        if (! isset($this->handlers[$commandClass])) {
            throw new InvalidArgumentException(
                "No handler registered for command: {$commandClass}"
            );
        }

        $handlerClass = $this->handlers[$commandClass];
        $handler = app($handlerClass);

        return $handler->handle($command);
    }

    /**
     * Register a command handler.
     */
    public function register(string $command, string $handler): void
    {
        $this->handlers[$command] = $handler;
    }

    /**
     * Get all registered handlers.
     */
    public function getHandlers(): array
    {
        return $this->handlers;
    }
}
