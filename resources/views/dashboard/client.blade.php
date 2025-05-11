@extends('layouts.dashboard')

@section('title', 'Client Dashboard')

@section('header')
    My Dashboard
@endsection

@section('navigation-links')
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        My Diary Cards
    </a>
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Progress
    </a>
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Skills
    </a>
    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition">
        Resources
    </a>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Client Info -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-16 w-16 bg-indigo-100 rounded-full flex items-center justify-center">
                        <span class="text-2xl font-bold text-indigo-700">{{ substr($dashboardData['user']['name'] ?? 'C', 0, 1) }}</span>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-lg font-semibold">{{ $dashboardData['user']['name'] ?? 'Client' }}</h2>
                        <p class="text-sm text-gray-500">
                            Therapist: {{ $dashboardData['user']['therapist']['name'] ?? 'Not Assigned' }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Stage: {{ $dashboardData['user']['stage'] ?? 'Not Set' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Diary Card Summary -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">My Diary Card Stats</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-indigo-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-indigo-500">Total Diary Cards</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['diaryCardSummary']['totalDiaryCards'] ?? 0 }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-green-500">Completion Rate</h3>
                        <p class="text-2xl font-bold">{{ number_format(($dashboardData['diaryCardSummary']['completionRate'] ?? 0) * 100, 1) }}%</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-yellow-500">Current Streak</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['diaryCardSummary']['streakDays'] ?? 0 }} days</p>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-blue-500">Weekly Progress</h3>
                        <p class="text-2xl font-bold">{{ $dashboardData['weeklyProgress']['completedDaysThisWeek'] ?? 0 }}/7</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Current Diary Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Today's Diary Card</h2>
                    <a href="#" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        {{ isset($dashboardData['diaryCardSummary']['currentDiaryCard']) ? 'Continue' : 'Start' }} Diary Card
                    </a>
                </div>
                
                @if(isset($dashboardData['diaryCardSummary']['currentDiaryCard']))
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-gray-500">Date:</span>
                            <span class="text-sm font-medium">{{ \Carbon\Carbon::parse($dashboardData['diaryCardSummary']['currentDiaryCard']->date)->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium text-gray-500">Status:</span>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $dashboardData['diaryCardSummary']['currentDiaryCard']->is_completed ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $dashboardData['diaryCardSummary']['currentDiaryCard']->is_completed ? 'Completed' : 'In Progress' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Entries:</span>
                            <span class="text-sm font-medium">{{ count($dashboardData['diaryCardSummary']['currentDiaryCard']->daily_entries ?? []) }}</span>
                        </div>
                    </div>
                @else
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <p class="text-gray-500">You haven't started today's diary card yet.</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Emotion Trends -->
        @if(!empty($dashboardData['emotionTrends']['emotionAverages'] ?? []))
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">Emotion Trends</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @foreach($dashboardData['emotionTrends']['emotionAverages'] as $emotion => $value)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">{{ ucfirst($emotion) }}</h3>
                        <p class="text-2xl font-bold">{{ number_format($value, 1) }}/5</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        <!-- Skill Usage -->
        @if(!empty($dashboardData['skillUsage']['mostUsedSkills'] ?? []))
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">My Most Used Skills</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($dashboardData['skillUsage']['mostUsedSkills'] as $skill => $count)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-500">{{ ucfirst($skill) }}</h3>
                        <p class="text-2xl font-bold">{{ $count }} times</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-lg font-semibold mb-4">My Skills</h2>
                <div class="bg-gray-50 rounded-lg p-6 text-center">
                    <p class="text-gray-500">No skill usage data available yet. Start tracking your skills in your diary card!</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
