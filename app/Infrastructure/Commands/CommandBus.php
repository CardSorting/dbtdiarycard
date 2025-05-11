<?php

namespace App\Infrastructure\Commands;

use App\Application\Commands\CommandBusInterface;
use App\Application\Commands\CommandInterface;
use App\Application\Commands\CommandHandlerInterface;
use Illuminate\Contracts\Container\Container;

class CommandBus implements CommandBusInterface
{
    /**
     * @var Container
     */
    private $container;

    /**
     * CommandBus constructor.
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
    public function dispatch(CommandInterface $command)
    {
        $handler = $this->resolveHandler($command);
        
        return $handler->handle($command);
    }

    /**
     * Resolve the command handler instance.
     * 
     * @param CommandInterface $command
     * @return CommandHandlerInterface
     */
    private function resolveHandler(CommandInterface $command): CommandHandlerInterface
    {
        $handlerClass = $this->getHandlerClass($command);
        
        return $this->container->make($handlerClass);
    }

    /**
     * Get the handler class for the given command.
     * 
     * @param CommandInterface $command
     * @return string
     */
    private function getHandlerClass(CommandInterface $command): string
    {
        $commandClass = get_class($command);
        $handlerClass = str_replace('Command', 'CommandHandler', $commandClass);
        
        return $handlerClass;
    }
}
