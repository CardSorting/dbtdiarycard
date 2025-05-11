<?php

namespace App\Application\Commands\DiaryCard;

use App\Application\Commands\CommandInterface;

class AssessRiskFromDiaryCardCommand implements CommandInterface
{
    /**
     * @var string
     */
    public string $diaryCardId;

    /**
     * Create a new AssessRiskFromDiaryCardCommand instance.
     */
    public function __construct(string $diaryCardId)
    {
        $this->diaryCardId = $diaryCardId;
    }
}
