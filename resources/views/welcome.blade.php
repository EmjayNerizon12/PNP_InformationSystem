<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PNP Information System') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-b from-blue-50 via-white to-sky-50 font-sans antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-3xl items-center justify-center px-6 py-12">
        <div
            class="w-full rounded-2xl border border-blue-100 bg-white/90 p-8 text-center shadow-xl shadow-blue-100 sm:p-12">
            <img src="{{ asset('logo/pnp.png') }}" alt="Philippine National Police Logo"
                class="mx-auto h-40 w-40 object-contain sm:h-56 sm:w-56">

            <h1 class="mt-6 text-3xl font-extrabold tracking-wide text-yellow-500 drop-shadow-[1px_1px_0_#000] sm:text-5xl">
                PNP Information System
            </h1>
            <p class="mt-1 text-base font-medium text-black">Basista, Pangasinan</p>

            <p class="mx-auto mt-4 max-w-2xl text-base text-slate-600 sm:text-lg">
                Personnel data management and operational records for the Philippine National Police.
            </p>

            <div class="mt-8">
                <x-primary-button class="ms-3">
                    <a href="{{ route('login') }}"
                        class="text-base"
                    >
                        {{ __('Log in') }}
                    </a>
                </x-primary-button>

            </div>
        </div>
    </main>
</body>

</html>
