<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="DBT Diary Card - A digital platform for therapists and clients to track emotions, urges, skills, and behaviors in dialectical behavior therapy (DBT)">

        <title>Register {{ ucfirst($role) }} | DBT Diary Card</title>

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
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            <div class="mt-8">
                <a href="/" class="flex items-center">
                    <span class="text-primary-600 dark:text-primary-400 text-2xl font-display font-semibold">DBT Diary Card</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        @if($role === 'client')
                            Join as a Client
                        @elseif($role === 'therapist')
                            Register as a Therapist
                        @elseif($role === 'organization_admin')
                            Register your Organization
                        @else
                            Create Account
                        @endif
                    </h2>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        @if($role === 'client')
                            Create your account to track your emotions, skills use, and progress in DBT therapy.
                        @elseif($role === 'therapist')
                            Create your account to monitor your clients' DBT progress and diary cards.
                        @elseif($role === 'organization_admin')
                            Register your clinic or treatment center to manage multiple therapists and clients.
                        @else
                            Please create your account to get started.
                        @endif
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                        <input id="name" type="text" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-primary-500 dark:focus:border-primary-500 focus:ring-primary-500 shadow-sm" name="name" value="{{ old('name') }}" required autofocus>
                        
                        @error('name')
                            <span class="text-red-600 text-sm mt-1" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input id="email" type="email" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-primary-500 dark:focus:border-primary-500 focus:ring-primary-500 shadow-sm" name="email" value="{{ old('email') }}" required>
                        
                        @error('email')
                            <span class="text-red-600 text-sm mt-1" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                        <input id="password" type="password" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-primary-500 dark:focus:border-primary-500 focus:ring-primary-500 shadow-sm" name="password" required autocomplete="new-password">
                        
                        @error('password')
                            <span class="text-red-600 text-sm mt-1" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password-confirm" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                        <input id="password-confirm" type="password" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-primary-500 dark:focus:border-primary-500 focus:ring-primary-500 shadow-sm" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <div class="flex items-center justify-between mb-4">
                        <div class="text-sm">
                            <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">
                                Already have an account?
                            </a>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            Create Account
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 text-center">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    By signing up, you agree to our
                    <a href="#" class="text-primary-600 hover:text-primary-500 dark:text-primary-400">Terms of Service</a>
                    and
                    <a href="#" class="text-primary-600 hover:text-primary-500 dark:text-primary-400">Privacy Policy</a>
                </div>
            </div>
        </div>
    </body>
</html>
