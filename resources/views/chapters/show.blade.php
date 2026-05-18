<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center gap-1 text-sm text-indigo-600 hover:text-indigo-800">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    {{ $course->title }}
                </a>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">
                    <span class="text-slate-400 font-medium">Chapitre {{ $chapter->position }} ·</span>
                    {{ $chapter->title }}
                </h1>
            </div>
            @if (auth()->id() === $course->formateur_id || auth()->user()->isAdmin())
                <div class="flex gap-2">
                    <a href="{{ route('chapters.edit', [$course, $chapter]) }}" class="btn-secondary text-xs">Modifier</a>
                    <form method="POST" action="{{ route('chapters.destroy', [$course, $chapter]) }}" onsubmit="return confirm('Supprimer ce chapitre ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn-danger text-xs">Supprimer</button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <article class="card p-8">
                <div class="prose prose-slate max-w-none whitespace-pre-line text-slate-700 leading-relaxed">{{ $chapter->content }}</div>

                @if ($chapter->pdf_path)
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <a href="{{ asset('storage/' . $chapter->pdf_path) }}" target="_blank" class="inline-flex items-center gap-3 bg-rose-50 text-rose-700 px-5 py-3 rounded-xl hover:bg-rose-100 transition group">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-rose-100 group-hover:bg-rose-200 transition">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </span>
                            <div>
                                <div class="font-semibold text-sm">Télécharger le PDF</div>
                                <div class="text-xs">Support pédagogique du chapitre</div>
                            </div>
                        </a>
                    </div>
                @endif
            </article>

            @if ($chapter->quiz)
                <div class="card overflow-hidden">
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 px-6 py-4 text-white">
                        <div class="flex items-center gap-2 text-sm font-medium opacity-90 mb-1">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Évaluation
                        </div>
                        <h2 class="text-xl font-bold">{{ $chapter->quiz->title }}</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4 text-sm mb-5">
                            <div>
                                <div class="text-slate-500 text-xs">Score minimum</div>
                                <div class="font-semibold text-slate-800">{{ $chapter->quiz->passing_score }}%</div>
                            </div>
                            @if ($progression && $progression->score > 0)
                                <div>
                                    <div class="text-slate-500 text-xs">Votre meilleur score</div>
                                    <div class="font-semibold {{ $progression->completed ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $progression->score }}% {{ $progression->completed ? '✓' : '' }}
                                    </div>
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('quizzes.show', [$course, $chapter, $chapter->quiz]) }}" class="btn-primary">
                            {{ ($progression && $progression->score > 0) ? 'Refaire le quiz' : 'Passer le quiz' }}
                        </a>
                    </div>
                </div>
            @else
                @if (auth()->id() === $course->formateur_id || auth()->user()->isAdmin())
                    <div class="card p-6 border-l-4 border-amber-400 bg-amber-50/40">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div class="flex-1">
                                <div class="font-semibold text-slate-800">Ce chapitre n'a pas encore de quiz</div>
                                <p class="text-sm text-slate-600 mt-1">Créez un quiz pour évaluer la compréhension des apprenants.</p>
                                <a href="{{ route('quizzes.create', [$course, $chapter]) }}" class="btn-primary mt-3 text-xs">+ Créer un quiz</a>
                            </div>
                        </div>
                    </div>
                @endif

                @if (! $progression?->completed)
                    <form method="POST" action="{{ route('chapters.complete', [$course, $chapter]) }}">
                        @csrf
                        <button class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white py-3 rounded-xl hover:opacity-95 font-semibold shadow-sm shadow-emerald-500/20 inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Marquer comme terminé
                        </button>
                    </form>
                @else
                    <div class="card p-4 border-l-4 border-emerald-400 bg-emerald-50/40 flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div class="text-emerald-800 font-medium">Chapitre terminé</div>
                    </div>
                @endif
            @endif

            <nav class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @if ($prevChapter)
                    <a href="{{ route('chapters.show', [$course, $prevChapter]) }}" class="card card-hover p-4 text-left">
                        <div class="text-xs text-slate-400 flex items-center gap-1">
                            <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Précédent
                        </div>
                        <div class="font-semibold text-slate-800 mt-0.5">{{ $prevChapter->title }}</div>
                    </a>
                @else
                    <div></div>
                @endif

                @if ($nextChapter)
                    <a href="{{ route('chapters.show', [$course, $nextChapter]) }}" class="card card-hover p-4 text-right">
                        <div class="text-xs text-slate-400 flex items-center justify-end gap-1">
                            Suivant
                            <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </div>
                        <div class="font-semibold text-slate-800 mt-0.5">{{ $nextChapter->title }}</div>
                    </a>
                @endif
            </nav>

        </div>
    </div>
</x-app-layout>
