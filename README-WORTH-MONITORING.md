# WORTH Monitoring System Documentation

The WORTH Monitoring system provides analytics and visualization for behavioral health clinic program effectiveness. It tracks client progress through diary card data, visualizes risk levels, displays metrics, and helps determine appropriate treatment duration.

## Architecture Overview

The system follows SOLID principles, Domain-Driven Design (DDD), Clean Architecture, and Command Query Responsibility Segregation (CQRS) patterns.

### Layer Structure

1. **Domain Layer**: Core business rules and models
   - Entities: `ProgressAnalysis`, `ClientMilestone`, etc.
   - Value Objects: `ProgressMetric`
   - Repository Interfaces: `ProgressAnalysisRepositoryInterface`, etc.
   - Service Interfaces: `ProgressAnalysisServiceInterface`, etc.

2. **Application Layer**: Use cases and application logic
   - Commands: `GenerateProgressAnalysisCommand`
   - Queries: `GetClientProgressAnalysesQuery`, `GetWorthDashboardQuery`
   - DTOs: `ProgressAnalysisDto`, `WorthDashboardDto`

3. **Infrastructure Layer**: Technical implementations
   - Service Implementations: Metrics services, analysis services
   - Repositories: Database access implementations
   - Controllers: Web and API endpoints

4. **Presentation Layer**: 
   - React Components: `WorthMonitoringDashboard.jsx`
   - Blade Views: `worth-monitoring.blade.php`

### Key Components

#### Metrics Calculation Services

Each metrics service focuses on a single domain area:

- `EmotionalRegulationMetricsService`: Analyzes emotional stability and trends
- `UrgeManagementMetricsService`: Tracks intensity and frequency of urges
- `BehavioralMetricsService`: Analyzes risk behaviors and actions
- `SkillsUtilizationMetricsService`: Tracks skill usage, effectiveness, and progression
- `ProgramEngagementMetricsService`: Monitors program participation metrics
- `MetricsAggregatorService`: Coordinates all metric calculations

#### Analysis Services

- `DiaryCardAnalysisService`: Analyzes individual diary cards and detects trends
- `ProgressAnalysisService`: Orchestrates the entire analysis workflow
- `MilestoneDetectionService`: Identifies significant client achievements
- `SummaryGenerationService`: Creates human-readable summaries and recommendations
- `RiskAssessmentService`: Evaluates client risk and treatment duration

#### Dashboard Components

- `ProgressAnalysisDashboardController`: API endpoints for dashboard data
- `WorthMonitoringDashboard.jsx`: React component for visualization
- `DashboardController`: Web routes for dashboard access

## Database Schema

The monitoring system relies on the following key tables:

1. `progress_analyses`: Stores generated progress analyses for clients
2. `client_milestones`: Records significant achievements by clients
3. `risk_assessments`: Stores risk evaluations based on diary card data
4. `diary_cards` and related tables: Raw data source for analysis

## API Endpoints

### Dashboard Data

```
GET /api/v1/progress-dashboard
```

Parameters:
- `start_date`: Filter by start date (optional)
- `end_date`: Filter by end date (optional)
- `risk_level`: Filter by risk level (1-5) (optional)
- `metric_types`: Filter by specific metric types (optional)
- `therapist_id`: Filter by therapist (optional)
- `organization_id`: Filter by organization (optional)

### Filter Options

```
GET /api/v1/progress-dashboard/filter-options
```

Returns available filter options for metrics and risk levels.

## Access

To access the WORTH Monitoring Dashboard:

1. Navigate to `/dashboard/worth-monitoring` in the application
2. The dashboard requires authentication and appropriate permissions
3. Users with ADMIN, THERAPIST, or ORGANIZATION_ADMIN roles have access

## Dashboard Features

1. **Summary Statistics**:
   - Total clients
   - Average treatment duration
   - High-risk client count

2. **Visualizations**:
   - Risk level distribution (pie chart)
   - Metrics overview (bar chart)
   - Milestone achievements (bar chart)

3. **Client Progress Table**:
   - Sortable list of clients with risk levels
   - Remaining treatment days
   - Progress percentage
   - Last analysis date

4. **Filtering Options**:
   - Date range selection
   - Risk level filtering
   - Metric type filtering

## SOLID Implementation

- **Single Responsibility**: Each service has one specific purpose
- **Open/Closed**: New metrics can be added without modifying existing components
- **Liskov Substitution**: All services implement interfaces that can be substituted
- **Interface Segregation**: Specific interfaces for specific purposes
- **Dependency Inversion**: High-level modules depend on abstractions
