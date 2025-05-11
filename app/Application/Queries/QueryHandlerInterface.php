<?php

namespace App\Application\Queries;

interface QueryHandlerInterface
{
    /**
     * Execute the query.
     *
     * @param QueryInterface $query
     * @return mixed
     */
    public function handle(QueryInterface $query);
}
