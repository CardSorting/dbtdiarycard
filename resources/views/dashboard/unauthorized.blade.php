@extends('layouts.dashboard')

@section('title', 'Unauthorized Access')

@section('header')
    Unauthorized Access
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0 h-12 w-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="h-6 w-6 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-lg font-semibold text-yellow-600">Unauthorized Access</h2>
                    </div>
                </div>
                
                <p class="text-gray-700 mb-4">
                    You do not have permission to access this dashboard. This could be due to one of the following reasons:
                </p>
                
                <ul class="list-disc list-inside text-gray-700 mb-4 ml-4">
                    <li>Your user account does not have the required role or permissions.</li>
                    <li>Your access to this dashboard has been restricted.</li>
                    <li>You need additional authorization to view this content.</li>
                </ul>
                
                <p class="text-gray-700 mb-4">
                    If you believe this is an error, please contact your administrator for assistance.
                </p>
                
                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Return to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
