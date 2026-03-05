<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-3xl font-semibold">{{ config('app.name', 'Laravel') }}</h1>
            <p class="mt-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="underline">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="underline">Login</a>
                    @if (Route::has('register'))
                        <span class="mx-2">|</span>
                        <a href="{{ route('register') }}" class="underline">Register</a>
                    @endif
                @endauth
            </p>
        </div>
    </div>
</body>
</html>
