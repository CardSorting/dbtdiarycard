<?php

namespace App\Application\DTOs\Dashboard;

class RiskDashboardDto
{
    /**
     * @var array
     */
    public array $highRiskClients;

    /**
     * @var array
     */
    public array $criticalRiskAssessments;

    /**
     * @var array
     */
    public array $recentAlerts;

    /**
     * @var array
     */
    public array $riskDistribution;

    /**
     * @var array
     */
    public array $riskTrends;

    /**
     * Create a new RiskDashboardDto instance.
     */
    public function __construct(
        array $highRiskClients,
        array $criticalRiskAssessments,
        array $recentAlerts,
        array $riskDistribution,
        array $riskTrends
    ) {
        $this->highRiskClients = $highRiskClients;
        $this->criticalRiskAssessments = $criticalRiskAssessments;
        $this->recentAlerts = $recentAlerts;
        $this->riskDistribution = $riskDistribution;
        $this->riskTrends = $riskTrends;
    }

    /**
     * Create a RiskDashboardDto from raw data.
     */
    public static function fromRawData(
        array $highRiskClients,
        array $criticalRiskAssessments,
        array $recentAlerts,
        array $riskDistribution,
        array $riskTrends
    ): self {
        return new self(
            $highRiskClients,
            $criticalRiskAssessments,
            $recentAlerts,
            $riskDistribution,
            $riskTrends
        );
    }

    /**
     * Get the total number of high risk clients.
     */
    public function getTotalHighRiskClients(): int
    {
        return count($this->highRiskClients);
    }

    /**
     * Get the total number of critical risk assessments.
     */
    public function getTotalCriticalRiskAssessments(): int
    {
        return count($this->criticalRiskAssessments);
    }

    /**
     * Get the total number of recent alerts.
     */
    public function getTotalRecentAlerts(): int
    {
        return count($this->recentAlerts);
    }

    /**
     * Get the risk distribution data.
     */
    public function getRiskDistribution(): array
    {
        return $this->riskDistribution;
    }

    /**
     * Get the risk trends data.
     */
    public function getRiskTrends(): array
    {
        return $this->riskTrends;
    }

    /**
     * Convert to array.
     */
    public function toArray(): array
    {
        return [
            'high_risk_clients' => $this->highRiskClients,
            'critical_risk_assessments' => $this->criticalRiskAssessments,
            'recent_alerts' => $this->recentAlerts,
            'risk_distribution' => $this->riskDistribution,
            'risk_trends' => $this->riskTrends,
        ];
    }
}
