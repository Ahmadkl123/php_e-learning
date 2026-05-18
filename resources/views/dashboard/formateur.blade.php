<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="text-xs uppercase tracking-wider text-indigo-600 font-semibold">Formateur</div>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">Bonjour, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
            </div>
            <a href="{{ route('courses.create') }}" class="btn-primary">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau cours
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Cours créés</div>
                        <div class="text-3xl font-bold mt-1 text-slate-900">{{ $courses->count() }}</div>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </span>
                </div>
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Étudiants inscrits</div>
                        <div class="text-3xl font-bold mt-1 text-slate-900">{{ $studentsCount }}</div>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-purple-100 text-purple-600">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                </div>
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Certificats délivrés</div>
                        <div class="text-3xl font-bold mt-1 text-slate-900">{{ $certificatesCount }}</div>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-base font-semibold text-slate-900 mb-4">Mes cours</h2>
                @if ($courses->isEmpty())
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 mb-3">
                            <svg class="w-6 h-6 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <p class="text-slate-500">Vous n'avez pas encore créé de cours.</p>
                        <a href="{{ route('courses.create') }}" class="btn-primary mt-4">Créer mon premier cours</a>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($courses as $c)
                            <li class="py-3 flex items-center gap-4">
                                <span class="inline-flex shrink-0 items-center justify-center w-12 h-12 rounded-xl cover-{{ ($c->id % 6) + 1 }} text-white font-bold">{{ strtoupper(substr($c->title, 0, 1)) }}</span>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('courses.show', $c) }}" class="font-semibold text-slate-800 hover:text-indigo-700 block truncate">{{ $c->title }}</a>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $c->chapters_count }} chapitres · {{ $c->enrollments_count }} inscrits</div>
                                </div>
                                @if ($c->published)
                                    <span class="badge-emerald">Publié</span>
                                @else
                                    <span class="badge-amber">Brouillon</span>
                                @endif
                                <a href="{{ route('courses.edit', $c) }}" class="btn-ghost text-xs">Éditer</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
