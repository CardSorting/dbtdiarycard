<?php

namespace App\Application\Queries;

interface QueryBusInterface
{
    /**
     * Dispatches the query to the appropriate handler.
     *
     * @param QueryInterface $query
     * @return mixed
     */
    public function dispatch(QueryInterface $query);
}
