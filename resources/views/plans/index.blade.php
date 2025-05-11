<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="DBT Diary Card - A digital platform for therapists and clients to track emotions, urges, skills, and behaviors in dialectical behavior therapy (DBT)">

        <title>DBT Diary Card | Plans & Pricing</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                tailwind.config = {
                    theme: {
                        extend: {
                            colors: {
                                primary: {
                                    50: '#f0f9ff',
                                    100: '#e0f2fe',
                                    200: '#bae6fd',
                                    300: '#7dd3fc',
                                    400: '#38bdf8',
                                    500: '#0ea5e9',
                                    600: '#0284c7',
                                    700: '#0369a1',
                                    800: '#075985',
                                    900: '#0c4a6e',
                                },
                                accent: {
                                    50: '#f0fdfa',
                                    100: '#ccfbf1',
                                    200: '#99f6e4',
                                    300: '#5eead4',
                                    400: '#2dd4bf',
                                    500: '#14b8a6',
                                    600: '#0d9488',
                                    700: '#0f766e',
                                    800: '#115e59',
                                    900: '#134e4a',
                                }
                            },
                            fontFamily: {
                                'sans': ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                                'display': ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            }
                        }
                    }
                }
            </script>
        @endif
    </head>
    <body class="antialiased bg-gray-50 dark:bg-gray-900">
        <!-- Header/Navigation -->
        <header class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm shadow-sm">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="/" class="text-primary-600 dark:text-primary-400 text-2xl font-display font-semibold">DBT Diary Card</a>
                        </div>
                        <nav class="hidden md:ml-10 md:flex md:space-x-8">
                            <a href="/#features" class="text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 px-3 py-2 text-sm font-medium">Features</a>
                            <a href="/#how-it-works" class="text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 px-3 py-2 text-sm font-medium">How It Works</a>
                            <a href="#" class="text-primary-600 dark:text-primary-400 border-b-2 border-primary-500 px-3 py-2 text-sm font-medium">Pricing</a>
                        </nav>
                    </div>
                    <div class="flex items-center">
                        @if (Route::has('login'))
                            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 px-3 py-2 text-sm font-medium">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 px-3 py-2 text-sm font-medium">
                                        Log in
                                    </a>
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <!-- Plans Tabs Section -->
        <section class="py-16 md:py-24">
            <div class="container mx-auto px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h1 class="text-4xl md:text-5xl font-display font-bold text-gray-900 dark:text-white mb-6">Choose Your Plan</h1>
                    <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                        Select the plan that's right for you and get started with a 14-day free trial. No credit card required.
                    </p>
                </div>

                <!-- User Type Tabs -->
                <div class="flex flex-wrap justify-center mb-12">
                    <nav class="flex space-x-4 p-1 bg-gray-100 dark:bg-gray-800 rounded-lg">
                        <a href="{{ route('plans.index', ['type' => 'client']) }}" class="px-4 py-2 rounded-md text-sm font-medium {{ $type === 'client' ? 'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">For Clients</a>
                        <a href="{{ route('plans.index', ['type' => 'therapist']) }}" class="px-4 py-2 rounded-md text-sm font-medium {{ $type === 'therapist' ? 'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">For Therapists</a>
                        <a href="{{ route('plans.index', ['type' => 'organization']) }}" class="px-4 py-2 rounded-md text-sm font-medium {{ $type === 'organization' ? 'bg-white dark:bg-gray-700 shadow text-primary-600 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">For Organizations</a>
                    </nav>
                </div>

                <!-- Plans Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @if($type === 'client' || $type === 'all')
                        <!-- Client Basic Plan -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-200 dark:border-gray-700 transition-transform hover:-translate-y-1">
                            <div class="px-6 py-8">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Basic</h3>
                                <div class="mt-4 flex items-baseline">
                                    <span class="text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">$9</span>
                                    <span class="ml-1 text-xl font-semibold text-gray-500 dark:text-gray-400">/month</span>
                                </div>
                                <p class="mt-5 text-gray-500 dark:text-gray-400">Perfect for individuals seeking DBT therapy support.</p>
                            </div>
                            <div class="px-6 pt-6 pb-8">
                                <ul role="list" class="mt-6 space-y-4">
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Daily emotion & urge tracking</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Skills practice recording</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Personal progress insights</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Basic analytics</span>
                                    </li>
                                </ul>
                                <div class="mt-8">
                                    <a href="{{ route('register.with.role', ['role' => 'client']) }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center px-4 py-2 rounded-md text-sm font-medium">
                                        Start 14-day free trial
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Client Premium Plan -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-xl border-2 border-primary-500 dark:border-primary-400 transform scale-105 transition-transform hover:-translate-y-1">
                            <div class="bg-primary-500 dark:bg-primary-600 py-2">
                                <p class="text-center text-sm font-medium text-white uppercase tracking-wide">Most Popular</p>
                            </div>
                            <div class="px-6 py-8">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Premium</h3>
                                <div class="mt-4 flex items-baseline">
                                    <span class="text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">$19</span>
                                    <span class="ml-1 text-xl font-semibold text-gray-500 dark:text-gray-400">/month</span>
                                </div>
                                <p class="mt-5 text-gray-500 dark:text-gray-400">Enhanced features for serious DBT practitioners.</p>
                            </div>
                            <div class="px-6 pt-6 pb-8">
                                <ul role="list" class="mt-6 space-y-4">
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">All Basic features</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Advanced analytics & insights</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Detailed skills effectiveness tracking</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Custom diary card templates</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Priority support</span>
                                    </li>
                                </ul>
                                <div class="mt-8">
                                    <a href="{{ route('register.with.role', ['role' => 'client']) }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center px-4 py-2 rounded-md text-sm font-medium">
                                        Start 14-day free trial
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($type === 'therapist' || $type === 'all')
                        <!-- Therapist Pro Plan -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-200 dark:border-gray-700 transition-transform hover:-translate-y-1">
                            <div class="px-6 py-8">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Professional</h3>
                                <div class="mt-4 flex items-baseline">
                                    <span class="text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">$49</span>
                                    <span class="ml-1 text-xl font-semibold text-gray-500 dark:text-gray-400">/month</span>
                                </div>
                                <p class="mt-5 text-gray-500 dark:text-gray-400">For individual therapists and practitioners.</p>
                            </div>
                            <div class="px-6 pt-6 pb-8">
                                <ul role="list" class="mt-6 space-y-4">
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Up to 20 active clients</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Comprehensive client dashboard</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Analytics and progress reports</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Custom diary card creation</span>
                                    </li>
                                </ul>
                                <div class="mt-8">
                                    <a href="{{ route('register.with.role', ['role' => 'therapist']) }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center px-4 py-2 rounded-md text-sm font-medium">
                                        Start 14-day free trial
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($type === 'organization' || $type === 'all')
                        <!-- Organization Enterprise Plan -->
                        <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-200 dark:border-gray-700 transition-transform hover:-translate-y-1">
                            <div class="px-6 py-8">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Enterprise</h3>
                                <div class="mt-4 flex items-baseline">
                                    <span class="text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">$199</span>
                                    <span class="ml-1 text-xl font-semibold text-gray-500 dark:text-gray-400">/month</span>
                                </div>
                                <p class="mt-5 text-gray-500 dark:text-gray-400">For clinics and mental health facilities.</p>
                            </div>
                            <div class="px-6 pt-6 pb-8">
                                <ul role="list" class="mt-6 space-y-4">
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Up to 10 therapists/staff</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Unlimited clients</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Organization-wide analytics</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Advanced permissions & roles</span>
                                    </li>
                                    <li class="flex space-x-3">
                                        <svg class="h-5 w-5 flex-shrink-0 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path
