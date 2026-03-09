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

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-100" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex">
            <aside class="hidden md:flex md:w-72 md:flex-col border-r border-gray-200 bg-white md:sticky md:top-0 md:h-screen">
                <div class="px-6 py-6 border-b border-gray-200">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('logo/pnp.png') }}" class="h-10 w-10 rounded bg-white p-1 border border-gray-200" alt="PNP Logo">
                        <div>
                            <div class="text-sm font-bold tracking-wide text-gray-900">PNP Information System</div>
                            <div class="text-xs text-gray-500">Basista, Pangasinan</div>
                        </div>
                    </a>
                </div>

                <div class="flex-1 px-4 py-6 space-y-3 overflow-y-auto">
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('personnels.index')" :active="request()->routeIs('personnels.*')">
                        Personnels
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                        Profile
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('dropdowns.index', ['type' => 'ranks'])" :active="request()->routeIs('dropdowns.*')">
                        Dropdowns
                    </x-sidebar-link>
                </div>

                <div class="px-4 py-5 border-t border-gray-200 space-y-3">
                    <div class="rounded-xl border border-gray-200 bg-white px-4 py-3">
                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>

                    <button type="button"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-left text-sm font-medium text-gray-700 transition hover:bg-gray-50 hover:text-gray-900"
                        x-on:click="$dispatch('open-modal', 'confirm-logout')">
                        Log Out
                    </button>
                </div>
            </aside>

            <div class="flex-1 min-w-0">
                <div class="md:hidden border-b border-gray-200 bg-white px-4 py-4 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('logo/pnp.png') }}" class="h-8 w-8 rounded bg-white p-1 border border-gray-200" alt="PNP Logo">
                        <span class="text-sm font-semibold text-gray-900">PNP Information System</span>
                    </a>

                    <button type="button" @click="sidebarOpen = true" class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white p-2 text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

                <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-40 bg-black/40 md:hidden" @click="sidebarOpen = false"></div>

                <aside x-cloak class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-gray-200 md:hidden transform transition-transform duration-200"
                    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
                    <div class="px-4 py-4 border-b border-gray-200 flex items-center justify-between">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2" @click="sidebarOpen = false">
                            <img src="{{ asset('logo/pnp.png') }}" class="h-8 w-8 rounded bg-white p-1 border border-gray-200" alt="PNP Logo">
                            <span class="text-sm font-semibold text-gray-900">PNP Information System</span>
                        </a>

                        <button type="button" @click="sidebarOpen = false" class="rounded-lg border border-gray-200 bg-white p-2 text-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="px-4 py-6 space-y-3">
                        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" @click="sidebarOpen = false">
                            Dashboard
                        </x-sidebar-link>

                        <x-sidebar-link :href="route('personnels.index')" :active="request()->routeIs('personnels.*')" @click="sidebarOpen = false">
                            Personnels
                        </x-sidebar-link>

                        <x-sidebar-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')" @click="sidebarOpen = false">
                            Profile
                        </x-sidebar-link>

                        <x-sidebar-link :href="route('dropdowns.index', ['type' => 'ranks'])" :active="request()->routeIs('dropdowns.*')" @click="sidebarOpen = false">
                            Dropdowns
                        </x-sidebar-link>
                    </div>

                    <div class="px-4 py-5 border-t border-gray-200 space-y-3 mt-auto">
                        <div class="rounded-xl border border-gray-200 bg-white px-4 py-3">
                            <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>

                        <button type="button"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-left text-sm font-medium text-gray-700 transition hover:bg-gray-50 hover:text-gray-900"
                            x-on:click="sidebarOpen = false; $dispatch('open-modal', 'confirm-logout')">
                            Log Out
                        </button>
                    </div>
                </aside>

                @isset($header)
                    <header class="border-b border-gray-200 bg-white">
                        <div class="px-6 py-5">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <x-modal name="confirm-logout" focusable maxWidth="md">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900">
                    Confirm Logout
                </h2>

                <p class="mt-2 text-sm text-gray-600">
                    Are you sure you want to log out of your account?
                </p>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'confirm-logout')">
                        Cancel
                    </x-secondary-button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-danger-button>
                            Log Out
                        </x-danger-button>
                    </form>
                </div>
            </div>
        </x-modal>
    </body>
</html>
