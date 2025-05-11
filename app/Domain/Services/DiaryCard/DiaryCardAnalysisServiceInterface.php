<?php

namespace App\Domain\Services\DiaryCard;

use App\Domain\Entities\DiaryCard;

interface DiaryCardAnalysisServiceInterface
{
    /**
     * Analyze a specific diary card.
     */
    public function analyzeDiaryCard(DiaryCard $diaryCard): array;
}
