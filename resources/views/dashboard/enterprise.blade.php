@extends('layouts.dashboard')

@section('title', 'Enterprise Dashboard')

@section('header')
    Enterprise Dashboard
@endsection

@section('navigation-links')
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Organizations
    </a>
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Analytics
    </a>
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Reports
    </a>
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Settings
    </a>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- System Overview -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">System Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-indigo-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-indigo-500">Organizations</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['organizationStats']['totalOrganizations'] ?? 0 }}</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-blue-500">Therapists</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['therapistStats']['totalTherapists'] ?? 0 }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-green-500">Clients</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['clientStats']['totalClients'] ?? 0 }}</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-purple-500">Active Users</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['clientStats']['activeClients'] + $dashboardData['therapistStats']['activeTherapists'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organization Performance -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">Top Performing Organizations</h2>
                <div class="overflow-hidden overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organization</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clients</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Therapists</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diary Card Completion</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Region</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($dashboardData['organizationStats']['topPerformingOrganizations'] ?? [] as $organization)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $organization->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $organization->clients_count ?? 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $organization->therapists_count ?? 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ number_format(($organization->diary_card_completion_rate ?? 0) * 100, 1) }}%
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $organization->region ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No organizations found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Clinical Metrics -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">Clinical Metrics</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-green-500">Overall Diary Card Completion Rate</h3>
                        <p class="text-2xl font-bold">{{ number_format(($dashboardData['clinicalMetrics']['overallDiaryCardCompletionRate'] ?? 0) * 100, 1) }}%</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-blue-500">Avg. Client Retention</h3>
                        <p class="text-2xl font-bold">{{ number_format(($dashboardData['clinicalMetrics']['averageClientRetention'] ?? 0), 1) }} months</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-purple-500">Avg. Progress Assessment</h3>
                        <p class="text-2xl font-bold">{{ number_format(($dashboardData['clinicalMetrics']['averageProgressAssessment'] ?? 0), 1) }}/10</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparative Analytics -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">Organization Comparison</h2>
                <div class="grid grid-cols-1 gap-4">
                    <!-- This would typically be a chart or graph. Placeholder for now. -->
                    <div class="bg-gray-50 p-4 rounded-lg h-64 flex items-center justify-center">
                        <p class="text-gray-500">Organization comparison chart would be displayed here.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Regional Distribution -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">Regional Distribution</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @forelse($dashboardData['organizationStats']['organizationsByRegion'] ?? [] as $region => $count)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">{{ ucfirst($region) }}</h3>
                        <p class="text-2xl font-bold">{{ $count }}</p>
                    </div>
                    @empty
                    <div class="col-span-4 bg-gray-50 p-4 rounded-lg">
                        <p class="text-center text-gray-500">No regional data available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Treatment Effectiveness -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">Treatment Approach Effectiveness</h2>
                <div class="grid grid-cols-1 gap-4">
                    <!-- This would typically be a chart or graph. Placeholder for now. -->
                    <div class="bg-gray-50 p-4 rounded-lg h-64 flex items-center justify-center">
                        <p class="text-gray-500">Treatment effectiveness comparison chart would be displayed here.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
