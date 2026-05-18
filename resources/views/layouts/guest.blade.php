<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Learning UPF') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased min-h-screen bg-slate-50">
        <div class="min-h-screen grid lg:grid-cols-2">
            {{-- Branding side --}}
            <div class="relative hidden lg:flex flex-col justify-between p-12 overflow-hidden gradient-mesh bg-white">
                <a href="/" class="flex items-center gap-3 relative">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-lg shadow-lg shadow-indigo-500/30">EL</span>
                    <div>
                        <div class="font-bold text-slate-800 tracking-tight">E-Learning <span class="text-indigo-600">UPF</span></div>
                        
                    </div>
                </a>

                <div class="relative">
                    <h2 class="text-4xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Apprenez à votre rythme.<br />
                        <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">Certifiez vos compétences.</span>
                    </h2>
                    <p class="mt-4 text-slate-600 max-w-md">Suivez des cours conçus par nos enseignants, passez des quiz, et obtenez un certificat à la fin de chaque formation.</p>

                    <div class="mt-8 grid grid-cols-3 gap-4 max-w-md">
                        <div class="card p-4">
                            <div class="text-2xl font-bold text-slate-900">3+</div>
                            <div class="text-xs text-slate-500 mt-0.5">Cours</div>
                        </div>
                        <div class="card p-4">
                            <div class="text-2xl font-bold text-slate-900">8</div>
                            <div class="text-xs text-slate-500 mt-0.5">Chapitres</div>
                        </div>
                        <div class="card p-4">
                            <div class="text-2xl font-bold text-slate-900">100%</div>
                            <div class="text-xs text-slate-500 mt-0.5">Gratuit</div>
                        </div>
                    </div>
                </div>

                <div class="relative text-xs text-slate-500">
                    © {{ date('Y') }}
                </div>
            </div>

            {{-- Form side --}}
            <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16">
                <div class="lg:hidden mb-8 flex items-center justify-center">
                    <a href="/" class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold shadow-lg shadow-indigo-500/30">EL</span>
                        <span class="font-bold text-slate-800">E-Learning <span class="text-indigo-600">UPF</span></span>
                    </a>
                </div>

                <div class="w-full max-w-md mx-auto">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
