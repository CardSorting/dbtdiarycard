<?php

namespace App\Application\Commands\DiaryCard;

use App\Application\Commands\CommandHandlerInterface;
use App\Application\Commands\CommandInterface;
use App\Domain\Entities\DiaryCard;
use App\Domain\Repositories\Interfaces\ClientRepositoryInterface;
use App\Domain\Repositories\Interfaces\DiaryCardRepositoryInterface;
use InvalidArgumentException;

class CreateDiaryCardCommandHandler implements CommandHandlerInterface
{
    /**
     * @var DiaryCardRepositoryInterface
     */
    private $diaryCardRepository;

    /**
     * @var ClientRepositoryInterface
     */
    private $clientRepository;

    /**
     * CreateDiaryCardCommandHandler constructor.
     * 
     * @param DiaryCardRepositoryInterface $diaryCardRepository
     * @param ClientRepositoryInterface $clientRepository
     */
    public function __construct(
        DiaryCardRepositoryInterface $diaryCardRepository,
        ClientRepositoryInterface $clientRepository
    ) {
        $this->diaryCardRepository = $diaryCardRepository;
        $this->clientRepository = $clientRepository;
    }

    /**
     * @inheritdoc
     */
    public function handle(CommandInterface $command): DiaryCard
    {
        if (!$command instanceof CreateDiaryCardCommand) {
            throw new InvalidArgumentException(sprintf(
                'Command handler %s can only handle commands of type %s',
                static::class,
                CreateDiaryCardCommand::class
            ));
        }

        $client = $this->clientRepository->find($command->getClientId());
        
        if (!$client) {
            throw new InvalidArgumentException(sprintf(
                'Client with ID %s not found',
                $command->getClientId()
            ));
        }

        // Check if a diary card already exists for this week
        $existingDiaryCard = $this->diaryCardRepository->findByClientAndWeek(
            $command->getClientId(),
            $command->getWeekStartDate()
        );

        if ($existingDiaryCard) {
            return $existingDiaryCard;
        }

        // Create a new diary card
        $diaryCard = $this->diaryCardRepository->createForClient($client, [
            'week_start_date' => $command->getWeekStartDate(),
            'filled_out_frequency' => $command->getFilledOutFrequency(),
            'filled_out_in_session' => $command->isFilledOutInSession(),
        ]);

        return $diaryCard;
    }
}
