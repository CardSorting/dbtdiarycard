<?php

namespace App\Application\Commands;

interface CommandHandlerInterface
{
    /**
     * Execute the command.
     *
     * @param CommandInterface $command
     * @return mixed
     */
    public function handle(CommandInterface $command);
}
