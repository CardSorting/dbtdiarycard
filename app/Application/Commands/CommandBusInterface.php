<?php

namespace App\Application\Commands;

interface CommandBusInterface
{
    /**
     * Dispatches the command to the appropriate handler.
     *
     * @param CommandInterface $command
     * @return mixed
     */
    public function dispatch(CommandInterface $command);
}
