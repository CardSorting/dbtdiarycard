<?php

namespace App\Application\Queries;

interface QueryInterface
{
    /**
     * Get the query's unique identifier.
     *
     * @return string
     */
    public function getQueryId(): string;
}
