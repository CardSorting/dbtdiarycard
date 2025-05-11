<?php

namespace App\Application\Commands;

interface CommandInterface
{
    /**
     * Get the command's unique identifier.
     *
     * @return string
     */
    public function getCommandId(): string;
}
