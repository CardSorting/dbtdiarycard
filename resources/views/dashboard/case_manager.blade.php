@extends('layouts.dashboard')

@section('title', 'Case Manager Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Case Manager Dashboard</h1>
            <p class="welcome-message">Welcome, {{ $user['name'] }}</p>
        </div>
    </div>

    <!-- Client Statistics Overview -->
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-users fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{ $clientStats['totalClients'] }}</div>
                            <div>Total Clients</div>
                        </div>
                    </div>
                </div>
                <a href="#">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-green">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-check-circle fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{ $clientStats['activeClients'] }}</div>
                            <div>Active Clients</div>
                        </div>
                    </div>
                </div>
                <a href="#">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-yellow">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-clipboard-check fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{ number_format($complianceStats['diaryCardCompletionRate'] * 100, 0) }}%</div>
                            <div>Diary Card Compliance</div>
                        </div>
                    </div>
                </div>
                <a href="#">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="panel panel-red">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                            <i class="fa fa-exclamation-triangle fa-5x"></i>
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge">{{ count($recentActivity['complianceAlerts'] ?? []) }}</div>
                            <div>Compliance Alerts</div>
                        </div>
                    </div>
                </div>
                <a href="#">
                    <div class="panel-footer">
                        <span class="pull-left">View Details</span>
                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                        <div class="clearfix"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Clinical Outcomes Overview -->
    <div class="row">
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-chart-line fa-fw"></i> Clinical Outcomes
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Improvement Rates</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Metric</th>
                                            <th>Improvement Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Emotional Regulation</td>
                                            <td>{{ number_format($clinicalMetrics['clinicalOutcomes']['improvementRates']['emotion'] * 100, 0) }}%</td>
                                        </tr>
                                        <tr>
                                            <td>Urge Management</td>
                                            <td>{{ number_format($clinicalMetrics['clinicalOutcomes']['improvementRates']['urges'] * 100, 0) }}%</td>
                                        </tr>
                                        <tr>
                                            <td>Behavior Control</td>
                                            <td>{{ number_format($clinicalMetrics['clinicalOutcomes']['improvementRates']['behavior'] * 100, 0) }}%</td>
                                        </tr>
                                        <tr>
                                            <td>Substance Use</td>
                                            <td>{{ number_format($clinicalMetrics['clinicalOutcomes']['improvementRates']['substance'] * 100, 0) }}%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h4>Stage Progressions</h4>
                            <div id="stage-progressions-chart"></div>
                            <p class="text-center text-muted">
                                Average Treatment Duration: {{ $clinicalMetrics['clinicalOutcomes']['averageTreatmentDuration'] ?? 'N/A' }} days
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-bell fa-fw"></i> Compliance Alerts
                </div>
                <div class="panel-body">
                    <div class="list-group">
                        @forelse($recentActivity['complianceAlerts'] ?? [] as $alert)
                            <a href="#" class="list-group-item">
                                <i class="fa fa-warning fa-fw"></i> {{ $alert['client_name'] }}
                                <span class="pull-right text-muted small"><em>{{ $alert['days_since_last_entry'] }} days since last entry</em>
                                </span>
                            </a>
                        @empty
                            <p class="text-center text-muted">No compliance alerts at this time.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trends and Analytics -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-chart-area fa-fw"></i> Client Population Trends
                    <div class="pull-right">
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                Actions
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu pull-right" role="menu">
                                <li><a href="#">Export Data</a></li>
                                <li><a href="#">Print Report</a></li>
                                <li class="divider"></li>
                                <li><a href="#">View Full Analytics</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4>Emotion Rating Trends (30 Day Average)</h4>
                            <div id="emotion-trends-chart"></div>
                        </div>
                        <div class="col-lg-6">
                            <h4>Skill Usage Trends (30 Day Average)</h4>
                            <div id="skill-usage-chart"></div>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 20px;">
                        <div class="col-lg-6">
                            <h4>Substance Use Trends (30 Day Average)</h4>
                            <div id="substance-use-chart"></div>
                        </div>
                        <div class="col-lg-6">
                            <h4>Diary Card Compliance Trend (8 Week)</h4>
                            <div id="compliance-trend-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Client Stage Distribution -->
    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-tasks fa-fw"></i> Client Distribution by Stage
                </div>
                <div class="panel-body">
                    <div id="stage-distribution-chart"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-calendar fa-fw"></i> Today's Appointments
                </div>
                <div class="panel-body">
                    <div class="list-group">
                        @forelse($upcomingAppointments['todayAppointments'] ?? [] as $appointment)
                            <a href="#" class="list-group-item">
                                <i class="fa fa-clock fa-fw"></i> {{ $appointment['time'] }} - {{ $appointment['client_name'] }}
                                <span class="pull-right text-muted small"><em>{{ $appointment['appointment_type'] }}</em>
                                </span>
                            </a>
                        @empty
                            <p class="text-center text-muted">No appointments scheduled for today.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-history fa-fw"></i> Recent Behavioral Notes
                </div>
                <div class="panel-body">
                    <div class="list-group">
                        @forelse($recentActivity['recentBehavioralNotes'] ?? [] as $note)
                            <a href="#" class="list-group-item">
                                <i class="fa fa-sticky-note fa-fw"></i> {{ $note['client_name'] }}
                                <span class="pull-right text-muted small"><em>{{ $note['created_at'] }}</em>
                                </span>
                                <p class="small text-muted">{{ Str::limit($note['content'], 100) }}</p>
                            </a>
                        @empty
                            <p class="text-center text-muted">No recent behavioral notes.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-flask fa-fw"></i> Recent Test Results
                </div>
                <div class="panel-body">
                    <div class="list-group">
                        @forelse($recentActivity['recentTestResults']['uaTests'] ?? [] as $test)
                            <a href="#" class="list-group-item">
                                <i class="fa fa-vial fa-fw"></i> UA Test: {{ $test['client_name'] }}
                                <span class="pull-right text-muted small"><em>{{ $test['created_at'] }}</em>
                                </span>
                                <p class="small text-muted">Result: {{ $test['result'] }}</p>
                            </a>
                        @empty
                            <p class="text-center text-muted">No recent UA tests.</p>
                        @endforelse

                        @forelse($recentActivity['recentTestResults']['breathalyzerTests'] ?? [] as $test)
                            <a href="#" class="list-group-item">
                                <i class="fa fa-wind fa-fw"></i> Breathalyzer: {{ $test['client_name'] }}
                                <span class="pull-right text-muted small"><em>{{ $test['created_at'] }}</em>
                                </span>
                                <p class="small text-muted">Result: {{ $test['result'] }}</p>
                            </a>
                        @empty
                            <p class="text-center text-muted">No recent breathalyzer tests.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function() {
        // Initialize charts with data from the backend
        // These are placeholder implementations and would need to be customized
        // based on the actual charting library used in your application
        
        // Emotion Trends Chart
        initEmotionTrendsChart({!! json_encode($clinicalMetrics['emotionTrends'] ?? []) !!});
        
        // Skill Usage Chart
        initSkillUsageChart({!! json_encode($clinicalMetrics['skillUsageTrends'] ?? []) !!});
        
        // Substance Use Chart
        initSubstanceUseChart({!! json_encode($clinicalMetrics['substanceUseTrends'] ?? []) !!});
        
        // Compliance Trend Chart
        initComplianceTrendChart({!! json_encode($complianceStats['weeklyCompletionTrend'] ?? []) !!});
        
        // Stage Distribution Chart
        initStageDistributionChart({!! json_encode($clientStats['clientsByStage'] ?? []) !!});
        
        // Stage Progressions Chart
        initStageProgressionsChart({!! json_encode($clinicalMetrics['clinicalOutcomes']['stageProgressions'] ?? []) !!});
    });
    
    function initEmotionTrendsChart(data) {
        // Implement chart initialization based on your charting library
        console.log('Emotion Trends Data:', data);
    }
    
    function initSkillUsageChart(data) {
        // Implement chart initialization based on your charting library
        console.log('Skill Usage Data:', data);
    }
    
    function initSubstanceUseChart(data) {
        // Implement chart initialization based on your charting library
        console.log('Substance Use Data:', data);
    }
    
    function initComplianceTrendChart(data) {
        // Implement chart initialization based on your charting library
        console.log('Compliance Trend Data:', data);
    }
    
    function initStageDistributionChart(data) {
        // Implement chart initialization based on your charting library
        console.log('Stage Distribution Data:', data);
    }
    
    function initStageProgressionsChart(data) {
        // Implement chart initialization based on your charting library
        console.log('Stage Progressions Data:', data);
    }
</script>
@endsection
