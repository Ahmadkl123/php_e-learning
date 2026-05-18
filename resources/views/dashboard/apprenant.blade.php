<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-xs uppercase tracking-wider text-indigo-600 font-semibold">Apprenant</div>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Bonjour, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
            <p class="text-sm text-slate-500 mt-1">Continuez votre apprentissage là où vous l'avez laissé.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Cours suivis</div>
                        <div class="text-3xl font-bold mt-1 text-slate-900">{{ $enrollments->count() }}</div>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </span>
                </div>
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Cours terminés</div>
                        <div class="text-3xl font-bold mt-1 text-slate-900">{{ $enrollments->whereNotNull('completed_at')->count() }}</div>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-purple-100 text-purple-600">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </div>
                <div class="card p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Certificats</div>
                        <div class="text-3xl font-bold mt-1 text-slate-900">{{ $certificates->count() }}</div>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                </div>
            </div>

            <div class="card p-6">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-base font-semibold text-slate-900">Continuer l'apprentissage</h2>
                    <a href="{{ route('courses.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Parcourir le catalogue →</a>
                </div>
                @if ($enrollments->isEmpty())
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 mb-3">
                            <svg class="w-6 h-6 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <p class="text-slate-500">Vous n'êtes inscrit à aucun cours.</p>
                        <a href="{{ route('courses.index') }}" class="btn-primary mt-4">Découvrir les cours</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($enrollments->take(4) as $e)
                            <a href="{{ route('courses.show', $e->course) }}" class="card card-hover p-4 flex items-center gap-4">
                                <span class="inline-flex shrink-0 items-center justify-center w-14 h-14 rounded-xl cover-{{ ($e->course->id % 6) + 1 }} text-white font-bold text-lg">{{ strtoupper(substr($e->course->title, 0, 1)) }}</span>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-slate-800 truncate">{{ $e->course->title }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Par {{ $e->course->formateur->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $e->course->chapters->count() }} chapitres</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($certificates->isNotEmpty())
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-semibold text-slate-900">Mes certificats récents</h2>
                        <a href="{{ route('certificates.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Tout voir →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($certificates->take(5) as $c)
                            <li class="py-3 flex items-center gap-3">
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium text-slate-800 truncate">{{ $c->course->title }}</div>
                                    <div class="text-xs text-slate-500">Émis le {{ $c->issued_at->format('d/m/Y') }}</div>
                                </div>
                                <a href="{{ route('certificates.show', $c) }}" class="btn-secondary text-xs">Voir</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
