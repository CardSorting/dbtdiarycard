@extends('layouts.app')

@section('title', 'Risk Monitoring Dashboard')

@section('styles')
<style>
    /* Additional custom styles can be added here */
    .risk-low {
        background-color: #4caf50;
        color: white;
    }
    .risk-moderate {
        background-color: #ff9800;
        color: white;
    }
    .risk-high {
        background-color: #f44336;
        color: white;
    }
    .risk-critical {
        background-color: #9c27b0;
        color: white;
    }
    .risk-badge {
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-block;
        font-size: 12px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h1 class="h3 mb-0">Risk Monitoring Dashboard</h1>
                </div>
                <div class="card-body">
                    <div id="risk-monitoring-app">
                        <!-- React will render here -->
                        <div class="text-center my-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading Risk Monitoring Dashboard...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mount the React component
        const rootElement = document.getElementById('risk-monitoring-app');
        if (rootElement && typeof ReactDOM !== 'undefined' && typeof RiskMonitoringDashboard !== 'undefined') {
            ReactDOM.render(React.createElement(RiskMonitoringDashboard), rootElement);
        } else {
            console.error('Unable to render Risk Monitoring Dashboard. Required resources not loaded.');
        }
    });
</script>
@endsection
