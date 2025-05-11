@extends('layouts.app')

@section('title', 'WORTH Monitoring Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <!-- React component will be mounted here -->
                    <div id="worth-monitoring-dashboard"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Mount the React component when the page loads
    document.addEventListener('DOMContentLoaded', function() {
        const element = document.getElementById('worth-monitoring-dashboard');
        if (element) {
            // Create the React component
            const worthDashboard = React.createElement(WorthMonitoringDashboard);
            ReactDOM.render(worthDashboard, element);
        }
    });
</script>
@endpush
