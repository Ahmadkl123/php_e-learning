<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Learning UPF') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white/80 backdrop-blur border-b border-slate-200/80">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                <x-flash />
                {{ $slot }}
            </main>

            <footer class="bg-white border-t border-slate-200 mt-16">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row md:justify-between gap-4 items-center">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold shadow-sm">EL</span>
                            <div class="text-sm">
                                <div class="font-semibold text-slate-800">E-Learning UPF</div>
                                <div class="text-slate-500">Apprendre, progresser, certifier.</div>
                            </div>
                        </div>
                        <div class="text-sm text-slate-500 text-center md:text-right">
                            <div>© {{ date('Y') }}</div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
