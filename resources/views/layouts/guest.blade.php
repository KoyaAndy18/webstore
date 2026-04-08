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
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)]">
            <div class="mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center space-x-3">
                    <img src="{{ asset('storage/motorcycles/logo.png') }}" alt="WebStore Logo" class="w-16 h-16 rounded-lg object-cover border border-white/30 shadow-lg" />
                    <span class="text-white text-xl font-bold tracking-tight">WebStore</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-6 py-8 bg-white/10 backdrop-blur-md border border-white/20 shadow-2xl overflow-hidden sm:rounded-3xl"> 
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
