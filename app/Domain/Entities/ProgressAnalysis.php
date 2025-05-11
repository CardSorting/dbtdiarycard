<?php

namespace App\Domain\Entities;

use App\Domain\Enums\MetricType;
use App\Domain\ValueObjects\ProgressMetric;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgressAnalysis extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'analysis_date',
        'analysis_period_start',
        'analysis_period_end',
        'summary',
        'metrics_data',
        'risk_level',
        'estimated_remaining_treatment_days',
        'recommended_actions',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'analysis_date' => 'datetime',
        'analysis_period_start' => 'datetime',
        'analysis_period_end' => 'datetime',
        'metrics_data' => 'array',
        'risk_level' => 'integer',
        'estimated_remaining_treatment_days' => 'integer',
    ];

    /**
     * Get the client that owns the progress analysis.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the client milestones associated with this analysis.
     */
    public function milestones(): HasMany
    {
        return $this->hasMany(ClientMilestone::class);
    }

    /**
     * Add a progress metric to this analysis.
     */
    public function addMetric(ProgressMetric $metric): void
    {
        $metrics = $this->metrics_data ?? [];
        $metrics[] = $metric->toArray();
        $this->metrics_data = $metrics;
    }

    /**
     * Get all metrics of a specific type.
     *
     * @param MetricType $metricType
     * @return array<ProgressMetric>
     */
    public function getMetricsByType(MetricType $metricType): array
    {
        $metrics = [];
        
        if (!$this->metrics_data) {
            return $metrics;
        }
        
        foreach ($this->metrics_data as $metricData) {
            if ($metricData['metricType'] === $metricType->value) {
                $metrics[] = ProgressMetric::fromArray($metricData);
            }
        }
        
        return $metrics;
    }

    /**
     * Get the average value for a specific metric type.
     */
    public function getAverageMetricValue(MetricType $metricType): ?float
    {
        $metrics = $this->getMetricsByType($metricType);
        
        if (empty($metrics)) {
            return null;
        }
        
        $sum = 0;
        foreach ($metrics as $metric) {
            $sum += $metric->getValue();
        }
        
        return $sum / count($metrics);
    }

    /**
     * Check if this analysis indicates high risk.
     */
    public function isHighRisk(): bool
    {
        return $this->risk_level >= 4; // Assuming 5-point scale
    }

    /**
     * Check if this analysis indicates progress compared to a previous analysis.
     */
    public function indicatesProgressComparedTo(ProgressAnalysis $previousAnalysis): bool
    {
        // Check if risk level has decreased
        if ($this->risk_level < $previousAnalysis->risk_level) {
            return true;
        }
        
        // Compare emotional regulation metrics
        $currentEmotionMetrics = $this->getAverageMetricValue(MetricType::NEGATIVE_EMOTION_REDUCTION);
        $previousEmotionMetrics = $previousAnalysis->getAverageMetricValue(MetricType::NEGATIVE_EMOTION_REDUCTION);
        
        if ($currentEmotionMetrics && $previousEmotionMetrics && $currentEmotionMetrics > $previousEmotionMetrics) {
            return true;
        }
        
        // Compare urge management metrics
        $currentUrgeMetrics = $this->getAverageMetricValue(MetricType::URGE_INTENSITY);
        $previousUrgeMetrics = $previousAnalysis->getAverageMetricValue(MetricType::URGE_INTENSITY);
        
        if ($currentUrgeMetrics && $previousUrgeMetrics && $currentUrgeMetrics < $previousUrgeMetrics) {
            return true;
        }
        
        // Compare skill usage metrics
        $currentSkillMetrics = $this->getAverageMetricValue(MetricType::SKILL_EFFECTIVENESS);
        $previousSkillMetrics = $previousAnalysis->getAverageMetricValue(MetricType::SKILL_EFFECTIVENESS);
        
        if ($currentSkillMetrics && $previousSkillMetrics && $currentSkillMetrics > $previousSkillMetrics) {
            return true;
        }
        
        return false;
    }
}
