<?php

namespace App\Support\Contracts;

interface CommandHandlerInterface
{
    /**
     * Handle the command.
     */
    public function handle(object $command): mixed;
}
