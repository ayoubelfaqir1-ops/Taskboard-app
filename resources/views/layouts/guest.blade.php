<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/css/darkmode.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex items-center justify-center bg-[#F4F4F4] dark:bg-gray-900 px-4 py-10">
            <div class="w-full max-w-md bg-white dark:bg-gray-800 shadow-lg rounded-2xl px-10 py-10">
                <!-- Dark Mode Toggle for Guest Pages -->
                <div class="flex justify-end mb-4">
                    <button onclick="toggleDarkMode()" id="darkModeToggle" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 dark:text-gray-400 hover:text-[#005461] dark:hover:text-[#00B7B5] hover:bg-[#F4F4F4] dark:hover:bg-gray-700 focus:outline-none focus:bg-[#F4F4F4] dark:focus:bg-gray-700 focus:text-[#005461] dark:focus:text-[#00B7B5] transition duration-150 ease-in-out">
                        <!-- Sun icon for light mode -->
                        <svg id="sunIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon icon for dark mode -->
                        <svg id="moonIcon" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                </div>
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
