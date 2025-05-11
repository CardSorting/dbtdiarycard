<?php

namespace App\Infrastructure\Services\DiaryCard;

use App\Domain\Entities\DiaryCard;
use App\Domain\Services\DiaryCard\DiaryCardAnalysisServiceInterface;

class DiaryCardAnalysisService implements DiaryCardAnalysisServiceInterface
{
    /**
     * Analyze a specific diary card.
     */
    public function analyzeDiaryCard(DiaryCard $diaryCard): array
    {
        $dailyEntries = $diaryCard->dailyEntries;
        $skillUseRatings = $diaryCard->skillUseRatings;
        $behaviorEntries = $diaryCard->behaviorEntries;
        
        $result = [
            'emotions' => [],
            'urges' => [],
            'behaviors' => [],
            'skills' => [],
        ];
        
        // Analyze emotions
        foreach ($dailyEntries as $entry) {
            foreach ($entry->emotionRatings as $emotion) {
                $type = $emotion->emotion_type->value;
                
                if (!isset($result['emotions'][$type])) {
                    $result['emotions'][$type] = [
                        'ratings' => [],
                        'average' => 0,
                        'max' => 0,
                    ];
                }
                
                $result['emotions'][$type]['ratings'][] = $emotion->rating;
                $result['emotions'][$type]['max'] = max($result['emotions'][$type]['max'], $emotion->rating);
            }
            
            // Analyze urges
            foreach ($entry->urgeRatings as $urge) {
                $type = $urge->urge_type->value;
                
                if (!isset($result['urges'][$type])) {
                    $result['urges'][$type] = [
                        'ratings' => [],
                        'average' => 0,
                        'max' => 0,
                        'concerning_days' => 0,
                    ];
                }
                
                $result['urges'][$type]['ratings'][] = $urge->rating;
                $result['urges'][$type]['max'] = max($result['urges'][$type]['max'], $urge->rating);
                
                if ($urge->isConcerning()) {
                    $result['urges'][$type]['concerning_days']++;
                }
            }
            
            // Analyze behaviors
            foreach ($entry->actionRecords as $action) {
                $type = $action->action_type->value;
                
                if (!isset($result['behaviors'][$type])) {
                    $result['behaviors'][$type] = [
                        'occurred' => false,
                        'count' => 0,
                    ];
                }
                
                if ($action->occurred) {
                    $result['behaviors'][$type]['occurred'] = true;
                    $result['behaviors'][$type]['count'] += $action->count ?? 1;
                }
            }
        }
        
        // Analyze skills
        foreach ($skillUseRatings as $skill) {
            $category = $skill->skill_category->value;
            $name = $skill->skill_name;
            
            if (!isset($result['skills'][$category])) {
                $result['skills'][$category] = [];
            }
            
            $result['skills'][$category][$name] = [
                'rating' => $skill->rating,
                'was_used' => $skill->wasUsedSuccessfully(),
                'was_helpful' => $skill->didHelp(),
            ];
        }
        
        // Calculate averages
        foreach ($result['emotions'] as $type => $data) {
            if (!empty($data['ratings'])) {
                $result['emotions'][$type]['average'] = array_sum($data['ratings']) / count($data['ratings']);
            }
        }
        
        foreach ($result['urges'] as $type => $data) {
            if (!empty($data['ratings'])) {
                $result['urges'][$type]['average'] = array_sum($data['ratings']) / count($data['ratings']);
            }
        }
        
        return $result;
    }
    
    /**
     * Calculate the trend between two diary cards.
     * Returns an array of metrics that have changed significantly.
     */
    public function calculateTrendBetweenCards(DiaryCard $currentCard, DiaryCard $previousCard): array
    {
        $currentAnalysis = $this->analyzeDiaryCard($currentCard);
        $previousAnalysis = $this->analyzeDiaryCard($previousCard);
        
        $trends = [
            'emotions' => [],
            'urges' => [],
            'behaviors' => [],
            'skills' => [],
        ];
        
        // Compare emotion metrics
        foreach ($currentAnalysis['emotions'] as $type => $current) {
            if (isset($previousAnalysis['emotions'][$type])) {
                $previous = $previousAnalysis['emotions'][$type];
                $change = $current['average'] - $previous['average'];
                
                // Only include significant changes (more than 0.5 points)
                if (abs($change) >= 0.5) {
                    $trends['emotions'][$type] = [
                        'change' => $change,
                        'direction' => $change > 0 ? 'increased' : 'decreased',
                        'significant' => abs($change) >= 1.0,
                    ];
                }
            }
        }
        
        // Compare urge metrics
        foreach ($currentAnalysis['urges'] as $type => $current) {
            if (isset($previousAnalysis['urges'][$type])) {
                $previous = $previousAnalysis['urges'][$type];
                $change = $current['average'] - $previous['average'];
                
                // Only include significant changes
                if (abs($change) >= 0.5) {
                    $trends['urges'][$type] = [
                        'change' => $change,
                        'direction' => $change > 0 ? 'increased' : 'decreased',
                        'significant' => abs($change) >= 1.0,
                    ];
                }
            }
        }
        
        // Compare behavior metrics
        foreach ($currentAnalysis['behaviors'] as $type => $current) {
            if (isset($previousAnalysis['behaviors'][$type])) {
                $previous = $previousAnalysis['behaviors'][$type];
                $countChange = $current['count'] - $previous['count'];
                
                // Only include non-zero changes
                if ($countChange !== 0) {
                    $trends['behaviors'][$type] = [
                        'change' => $countChange,
                        'direction' => $countChange > 0 ? 'increased' : 'decreased',
                        'significant' => true, // Any change in risk behaviors is significant
                    ];
                }
            }
        }
        
        // Compare skill metrics
        foreach ($currentAnalysis['skills'] as $category => $skills) {
            $trends['skills'][$category] = [];
            
            foreach ($skills as $name => $current) {
                if (isset($previousAnalysis['skills'][$category][$name])) {
                    $previous = $previousAnalysis['skills'][$category][$name];
                    $ratingChange = $current['rating'] - $previous['rating'];
                    
                    // Only include significant changes
                    if (abs($ratingChange) >= 1.0) {
                        $trends['skills'][$category][$name] = [
                            'change' => $ratingChange,
                            'direction' => $ratingChange > 0 ? 'improved' : 'declined',
                            'significant' => abs($ratingChange) >= 2.0,
                        ];
                    }
                }
            }
            
            // Remove empty categories
            if (empty($trends['skills'][$category])) {
                unset($trends['skills'][$category]);
            }
        }
        
        return $trends;
    }
}
