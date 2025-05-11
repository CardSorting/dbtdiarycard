<?php

namespace App\Infrastructure\Queries;

use App\Application\Queries\QueryBusInterface;
use App\Application\Queries\QueryInterface;
use App\Application\Queries\QueryHandlerInterface;
use Illuminate\Contracts\Container\Container;

class QueryBus implements QueryBusInterface
{
    /**
     * @var Container
     */
    private $container;

    /**
     * QueryBus constructor.
     * 
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * @inheritdoc
     */
    public function dispatch(QueryInterface $query)
    {
        $handler = $this->resolveHandler($query);
        
        return $handler->handle($query);
    }

    /**
     * Resolve the query handler instance.
     * 
     * @param QueryInterface $query
     * @return QueryHandlerInterface
     */
    private function resolveHandler(QueryInterface $query): QueryHandlerInterface
    {
        $handlerClass = $this->getHandlerClass($query);
        
        return $this->container->make($handlerClass);
    }

    /**
     * Get the handler class for the given query.
     * 
     * @param QueryInterface $query
     * @return string
     */
    private function getHandlerClass(QueryInterface $query): string
    {
        $queryClass = get_class($query);
        $handlerClass = str_replace('Query', 'QueryHandler', $queryClass);
        
        return $handlerClass;
    }
}
