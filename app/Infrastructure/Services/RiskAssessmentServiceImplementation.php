<?php

namespace App\Infrastructure\Services;

use App\Domain\Entities\Client;
use App\Domain\Entities\DiaryCard;
use App\Domain\Entities\RiskAssessment;
use App\Domain\Entities\RiskFactor;
use App\Domain\Enums\RiskLevel;
use App\Domain\Enums\RiskType;
use App\Domain\Enums\RiskTriggerSource;
use App\Domain\Repositories\Interfaces\RiskAssessmentRepositoryInterface;
use App\Domain\Repositories\Interfaces\RiskAlertRepositoryInterface;
use App\Domain\Services\RiskAssessmentService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class RiskAssessmentServiceImplementation implements RiskAssessmentService
{
    protected $riskAssessmentRepository;
    protected $riskAlertRepository;

    public function __construct(
        RiskAssessmentRepositoryInterface $riskAssessmentRepository,
        RiskAlertRepositoryInterface $riskAlertRepository
    ) {
        $this->riskAssessmentRepository = $riskAssessmentRepository;
        $this->riskAlertRepository = $riskAlertRepository;
    }

    /**
     * Assess all risk types from a diary card.
     */
    public function assessRiskFromDiaryCard(DiaryCard $diaryCard): array
    {
        $client = $diaryCard->client;
        $assessments = [];

        // Get all necessary data for assessments
        $dailyEntries = $diaryCard->dailyEntries;
        $emotionRatings = $dailyEntries->flatMap(fn($entry) => $entry->emotionRatings);
        $urgeRatings = $dailyEntries->flatMap(fn($entry) => $entry->urgeRatings);
        $actionRecords = $dailyEntries->flatMap(fn($entry) => $entry->actionRecords);
        $substanceUseRecords = $dailyEntries->flatMap(fn($entry) => $entry->substanceUseRecords);

        // Perform individual risk assessments
        $assessments[RiskType::Emotional->value] = $this->assessEmotionalRisk($client, $emotionRatings);
        $assessments[RiskType::SelfHarm->value] = $this->assessSelfHarmRisk($client, $urgeRatings, $actionRecords);
        $assessments[RiskType::Suicide->value] = $this->assessSuicideRisk($client, $urgeRatings, $actionRecords);
        $assessments[RiskType::Substance->value] = $this->assessSubstanceRisk($client, $urgeRatings, $substanceUseRecords);

        // Generate overall risk assessment
        $assessments[RiskType::Overall->value] = $this->generateOverallRiskAssessment($client, $assessments);

        // Update links between assessments and diary card
        foreach ($assessments as $assessment) {
            $assessment->diary_card_id = $diaryCard->id;
            $assessment->save();
        }

        return $assessments;
    }

    /**
     * Generate an overall risk assessment based on individual risk assessments.
     */
    public function generateOverallRiskAssessment(Client $client, array $individualAssessments): RiskAssessment
    {
        // Calculate the overall risk score using weighted contributions
        $totalScore = 0;
        $totalWeight = 0;
        $highestLevel = RiskLevel::Low;
        $notes = [];

        foreach ($individualAssessments as $assessment) {
            $weight = $this->getRiskTypeWeight($assessment->risk_type);
            $levelValue = $assessment->risk_level->severity();
            $normalizedLevelValue = ($levelValue - 1) / 3; // Normalize to 0-1 scale
            
            $totalScore += $normalizedLevelValue * $weight;
            $totalWeight += $weight;
            
            // Track the highest risk level found
            if ($assessment->risk_level->severity() > $highestLevel->severity()) {
                $highestLevel = $assessment->risk_level;
            }
            
            // Add assessment details to notes
            $notes[] = "{$assessment->risk_type->label()}: {$assessment->risk_level->label()}";
        }

        // Calculate the final score
        $overallScore = $totalWeight > 0 ? $totalScore / $totalWeight : 0;
        
        // Determine the overall risk level
        // The overall level is at least the calculated level but can be higher based on individual assessments
        $calculatedLevel = $this->calculateRiskLevel($overallScore);
        $finalLevel = $calculatedLevel->severity() > $highestLevel->severity() ? $calculatedLevel : $highestLevel;

        // Create the overall assessment
        $notesText = "Overall Risk Assessment\n" . implode("\n", $notes);
        
        return $this->riskAssessmentRepository->create([
            'client_id' => $client->id,
            'risk_type' => RiskType::Overall,
            'risk_level' => $finalLevel,
            'generated_at' => now(),
            'notes' => $notesText,
            'is_active' => true,
        ]);
    }

    /**
     * Assess emotional risk for a client based on emotion ratings.
     */
    public function assessEmotionalRisk(Client $client, Collection $emotionRatings): RiskAssessment
    {
        // Calculate emotional risk score
        $riskScore = 0;
        $relevantRatingsCount = 0;
        $highRatings = [];

        foreach ($emotionRatings as $rating) {
            $emotionType = $rating->emotion_type;
            $value = $rating->rating / 5; // Normalize to 0-1 scale
            $weight = $this->getEmotionWeight($emotionType);
            
            // Only consider negative emotions for risk calculation
            if ($weight > 0) {
                $riskScore += $value * $weight;
                $relevantRatingsCount++;
                
                // Track high ratings for notes
                if ($rating->isHigh()) {
                    $highRatings[] = "{$emotionType->value}: {$rating->rating}/5" .
                        ($rating->notes ? " - {$rating->notes}" : "");
                }
            }
        }

        // Calculate final score
        $finalScore = $relevantRatingsCount > 0 ? $riskScore / $relevantRatingsCount : 0;
        
        // Determine risk level
        $riskLevel = $this->calculateRiskLevel($finalScore);
        
        // Create notes
        $notes = "Emotional Risk Assessment\n";
        if (!empty($highRatings)) {
            $notes .= "High emotional ratings detected:\n" . implode("\n", $highRatings);
        } else {
            $notes .= "No high emotional ratings detected.";
        }

        // Create the assessment
        $assessment = $this->riskAssessmentRepository->create([
            'client_id' => $client->id,
            'risk_type' => RiskType::Emotional,
            'risk_level' => $riskLevel,
            'generated_at' => now(),
            'notes' => $notes,
            'is_active' => true,
        ]);

        // Create risk factors for high emotions
        foreach ($emotionRatings as $rating) {
            if ($rating->isHigh()) {
                RiskFactor::fromEmotionRating($assessment, $rating);
            }
        }

        // Create alert if risk level is high or critical
        if ($riskLevel->requiresImmediateAttention()) {
            $assessment->createAlert(
                RiskTriggerSource::EmotionRating->value,
                ['high_ratings' => $highRatings],
                $riskLevel === RiskLevel::Critical
            );
        }

        return $assessment;
    }

    /**
     * Assess self-harm risk for a client based on urge ratings and actions.
     */
    public function assessSelfHarmRisk(Client $client, Collection $urgeRatings, Collection $actions): RiskAssessment
    {
        // Filter to self-harm related items
        $selfHarmUrges = $urgeRatings->filter(fn($u) => $u->urge_type->value === 'self_harm');
        $selfHarmActions = $actions->filter(fn($a) => $a->action_type->value === 'self_harm');
        
        // Calculate risk score
        $score = 0;
        $maxUrgeScore = 0;
        $hasAction = false;
        $actionCount = 0;
        $urgeNotes = [];
        $actionNotes = [];
        
        // Check urges
        foreach ($selfHarmUrges as $urge) {
            $normalizedValue = $urge->rating / 5;
            $maxUrgeScore = max($maxUrgeScore, $normalizedValue);
            
            if ($urge->isHigh()) {
                $urgeNotes[] = "High self-harm urge rating: {$urge->rating}/5" . 
                    ($urge->notes ? " - {$urge->notes}" : "");
            }
        }
        
        // Check actions
        foreach ($selfHarmActions as $action) {
            if ($action->occurred) {
                $hasAction = true;
                $actionCount += $action->count ?? 1;
                $actionNotes[] = "Self-harm action recorded" . 
                    ($action->count > 1 ? " ({$action->count} instances)" : "") .
                    ($action->notes ? " - {$action->notes}" : "");
            }
        }
        
        // Calculate final score
        // Actions are weighted heavily
        if ($hasAction) {
            $score = 0.7 + (min($actionCount, 5) / 15); // Base 0.7 plus up to 0.3 for multiple actions
        } else {
            $score = $maxUrgeScore * 0.6; // Urges alone score lower than actual actions
        }
        
        // Determine risk level
        $riskLevel = $this->calculateRiskLevel($score);
        
        // If there are actions, increase risk level
        if ($hasAction && $riskLevel->severity() < RiskLevel::High->severity()) {
            $riskLevel = RiskLevel::High;
        }
        
        // Create notes
        $notes = "Self-Harm Risk Assessment\n";
        if (!empty($actionNotes)) {
            $notes .= "Self-harm actions detected:\n" . implode("\n", $actionNotes) . "\n\n";
        }
        if (!empty($urgeNotes)) {
            $notes .= "Self-harm urges detected:\n" . implode("\n", $urgeNotes);
        }
        if (empty($actionNotes) && empty($urgeNotes)) {
            $notes .= "No self-harm actions or urges detected.";
        }
        
        // Create the assessment
        $assessment = $this->riskAssessmentRepository->create([
            'client_id' => $client->id,
            'risk_type' => RiskType::SelfHarm,
            'risk_level' => $riskLevel,
            'generated_at' => now(),
            'notes' => $notes,
            'is_active' => true,
        ]);
        
        // Create risk factors
        foreach ($selfHarmUrges as $urge) {
            if ($urge->isConcerning()) {
                RiskFactor::fromUrgeRating($assessment, $urge);
            }
        }
        
        foreach ($selfHarmActions as $action) {
            if ($action->occurred) {
                RiskFactor::fromActionRecord($assessment, $action);
            }
        }
        
        // Create alert if risk level is high or critical
        if ($riskLevel->requiresImmediateAttention()) {
            $assessment->createAlert(
                $hasAction ? RiskTriggerSource::ActionRecord->value : RiskTriggerSource::UrgeRating->value,
                [
                    'actions' => $actionNotes,
                    'urges' => $urgeNotes
                ],
                $riskLevel === RiskLevel::Critical || $hasAction
            );
        }
        
        return $assessment;
    }

    /**
     * Assess suicide risk for a client based on urge ratings and actions.
     */
    public function assessSuicideRisk(Client $client, Collection $urgeRatings, Collection $actions): RiskAssessment
    {
        // Filter to suicide related items
        $suicideUrges = $urgeRatings->filter(fn($u) => $u->urge_type->value === 'suicide');
        $suicideActions = $actions->filter(fn($a) => $a->action_type->value === 'suicide_attempt');
        
        // Calculate risk score
        $score = 0;
        $maxUrgeScore = 0;
        $hasAction = false;
        $actionCount = 0;
        $urgeNotes = [];
        $actionNotes = [];
        
        // Check urges
        foreach ($suicideUrges as $urge) {
            $normalizedValue = $urge->rating / 5;
            $maxUrgeScore = max($maxUrgeScore, $normalizedValue);
            
            if ($urge->isConcerning()) {
                $urgeNotes[] = "Concerning suicide urge rating: {$urge->rating}/5" . 
                    ($urge->notes ? " - {$urge->notes}" : "");
            }
        }
        
        // Check actions
        foreach ($suicideActions as $action) {
            if ($action->occurred) {
                $hasAction = true;
                $actionCount += $action->count ?? 1;
                $actionNotes[] = "Suicide attempt recorded" . 
                    ($action->count > 1 ? " ({$action->count} instances)" : "") .
                    ($action->notes ? " - {$action->notes}" : "");
            }
        }
        
        // Calculate final score
        // Suicide attempts are extremely concerning
        if ($hasAction) {
            $score = 0.9 + (min($actionCount, 1) / 10); // Base 0.9 plus up to 0.1 for multiple attempts
        } else {
            $score = $maxUrgeScore * 0.8; // Urges alone score high for suicide
        }
        
        // Determine risk level
        $riskLevel = $this->calculateRiskLevel($score);
        
        // If there are actions or high urges, increase risk level
        if ($hasAction) {
            $riskLevel = RiskLevel::Critical;
        } elseif ($maxUrgeScore >= 0.6 && $riskLevel->severity() < RiskLevel::High->severity()) {
            $riskLevel = RiskLevel::High;
        }
        
        // Create notes
        $notes = "Suicide Risk Assessment\n";
        if (!empty($actionNotes)) {
            $notes .= "Suicide attempts detected:\n" . implode("\n", $actionNotes) . "\n\n";
        }
        if (!empty($urgeNotes)) {
            $notes .= "Suicide urges detected:\n" . implode("\n", $urgeNotes);
        }
        if (empty($actionNotes) && empty($urgeNotes)) {
            $notes .= "No suicide attempts or urges detected.";
        }
        
        // Create the assessment
        $assessment = $this->riskAssessmentRepository->create([
            'client_id' => $client->id,
            'risk_type' => RiskType::Suicide,
            'risk_level' => $riskLevel,
            'generated_at' => now(),
            'notes' => $notes,
            'is_active' => true,
        ]);
        
        // Create risk factors
        foreach ($suicideUrges as $urge) {
            if ($urge->isConcerning()) {
                RiskFactor::fromUrgeRating($assessment, $urge);
            }
        }
        
        foreach ($suicideActions as $action) {
            if ($action->occurred) {
                RiskFactor::fromActionRecord($assessment, $action);
            }
        }
        
        // Create alert if risk level is high or critical - always escalate suicide
        if ($riskLevel->requiresImmediateAttention()) {
            $assessment->createAlert(
                $hasAction ? RiskTriggerSource::ActionRecord->value : RiskTriggerSource::UrgeRating->value,
                [
                    'actions' => $actionNotes,
                    'urges' => $urgeNotes
                ],
                true // Always escalate suicide concerns
            );
        }
        
        return $assessment;
    }

    /**
     * Assess substance use risk for a client based on urge ratings and substance use records.
     */
    public function assessSubstanceRisk(Client $client, Collection $urgeRatings, Collection $substanceUses): RiskAssessment
    {
        // Filter to substance use related items
        $useUrges = $urgeRatings->filter(fn($u) => $u->urge_type->value === 'use');
        
        // Calculate risk score
        $score = 0;
        $maxUrgeScore = 0;
        $hasUse = $substanceUses->isNotEmpty();
        $urgeNotes = [];
        $useNotes = [];
        
        // Check urges
        foreach ($useUrges as $urge) {
            $normalizedValue = $urge->rating / 5;
            $maxUrgeScore = max($maxUrgeScore, $normalizedValue);
            
            if ($urge->isHigh()) {
                $urgeNotes[] = "High substance use urge rating: {$urge->rating}/5" . 
                    ($urge->notes ? " - {$urge->notes}" : "");
            }
        }
        
        // Check substance use records
        foreach ($substanceUses as $use) {
            $useNotes[] = "Substance use recorded: {$use->substance_type->value}" . 
                ($use->details ? " - {$use->details}" : "");
        }
        
        // Calculate final score
        if ($hasUse) {
            $score = 0.6 + ($maxUrgeScore * 0.4); // Base 0.6 for use plus up to 0.4 for urge level
        } else {
            $score = $maxUrgeScore * 0.5; // Urges alone
        }
        
        // Determine risk level
        $riskLevel = $this->calculateRiskLevel($score);
        
        // Create notes
        $notes = "Substance Use Risk Assessment\n";
        if (!empty($useNotes)) {
            $notes .= "Substance use recorded:\n" . implode("\n", $useNotes) . "\n\n";
        }
        if (!empty($urgeNotes)) {
            $notes .= "Substance use urges detected:\n" . implode("\n", $urgeNotes);
        }
        if (empty($useNotes) && empty($urgeNotes)) {
            $notes .= "No substance use or urges detected.";
        }
        
        // Create the assessment
        $assessment = $this->riskAssessmentRepository->create([
            'client_id' => $client->id,
            'risk_type' => RiskType::Substance,
            'risk_level' => $riskLevel,
            'generated_at' => now(),
            'notes' => $notes,
            'is_active' => true,
        ]);
        
        // Create risk factors
        foreach ($useUrges as $urge) {
            if ($urge->isConcerning()) {
                RiskFactor::fromUrgeRating($assessment, $urge);
            }
        }
        
        // Create alert if risk level is high or critical
        if ($riskLevel->requiresImmediateAttention()) {
            $assessment->createAlert(
                $hasUse ? RiskTriggerSource::SubstanceUse->value : RiskTriggerSource::UrgeRating->value,
                [
                    'uses' => $useNotes,
                    'urges' => $urgeNotes
                ],
                $riskLevel === RiskLevel::Critical
            );
        }
        
        return $assessment;
    }

    /**
     * Calculate the risk level from a normalized risk score.
     */
    public function calculateRiskLevel(float $normalizedScore): RiskLevel
    {
        // Ensure score is between 0 and 1
        $score = max(0, min(1, $normalizedScore));
        
        if ($score >= 0.75) {
            return RiskLevel::Critical;
        } elseif ($score >= 0.5) {
            return RiskLevel::High;
        } elseif ($score >= 0.25) {
            return RiskLevel::Moderate;
        } else {
            return RiskLevel::Low;
        }
    }

    /**
     * Get historical risk trend for a client over a specific period.
     */
    public function getRiskTrend(Client $client, RiskType $riskType, \DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        $assessments = $this->riskAssessmentRepository->findByClient($client, [
            'risk_type' => $riskType->value,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ])->sortBy('generated_at');
        
        $trend = [];
        
        foreach ($assessments as $assessment) {
            $date = $assessment->generated_at->format('Y-m-d');
            $trend[] = [
                'date' => $date,
                'risk_level' => $assessment->risk_level->value,
                'severity' => $assessment->risk_level->severity(),
                'notes' => $assessment->notes,
            ];
        }
        
        return $trend;
    }
    
    /**
     * Find clients that need immediate attention based on their risk assessments.
     */
    public function findClientsNeedingImmediateAttention(): Collection
    {
        return $this->riskAssessmentRepository->findClientsWithHighRisk();
    }
    
    /**
     * Process new diary card entries to detect risk changes.
     */
    public function processNewDiaryCardEntries(DiaryCard $diaryCard): void
    {
        $this->assessRiskFromDiaryCard($diaryCard);
    }
    
    /**
     * Get the weight for a risk type when calculating overall risk.
     */
    private function getRiskTypeWeight(RiskType $riskType): float
    {
        return match($riskType) {
            RiskType::Suicide => 1.0,
            RiskType::SelfHarm => 0.9,
            RiskType::Substance => 0.7,
            RiskType::Emotional => 0.6,
            default => 0.5,
        };
    }
    
    /**
     * Get the weight for an emotion type in risk calculation.
     */
    private function getEmotionWeight($emotionType): float
    {
        return match($emotionType->value) {
            'physical_misery' => 0.7,
            'anger' => 0.6,
            'shame' => 0.7,
            'guilt' => 0.7,
            'sadness' => 0.8,
            'fear' => 0.7,
            'envy' => 0.5,
            'jealousy' => 0.5,
            'joy' => -0.5, // Negative weight (reduces risk)
            'peace' => -0.6, // Negative weight (reduces risk)
            'love' => -0.4, // Negative weight (reduces risk)
            default => 0.5,
        };
    }
}
