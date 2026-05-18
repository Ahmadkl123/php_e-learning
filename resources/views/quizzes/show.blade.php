<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('chapters.show', [$course, $chapter]) }}" class="inline-flex items-center gap-1 text-sm text-indigo-600 hover:text-indigo-800">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour au chapitre
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $quiz->title }}</h1>
            <div class="flex gap-3 items-center text-sm text-slate-500 mt-1">
                <span>{{ $quiz->questions->count() }} question(s)</span>
                <span>·</span>
                <span>Score requis : <strong class="text-slate-700">{{ $quiz->passing_score }}%</strong></span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('quizzes.submit', [$course, $chapter, $quiz]) }}" class="space-y-5">
                @csrf

                @foreach ($quiz->questions as $i => $question)
                    <div class="card p-6">
                        <div class="flex items-start gap-3 mb-4">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm shrink-0">{{ $i + 1 }}</span>
                            <div class="font-semibold text-slate-800 text-lg leading-snug pt-1">{{ $question->text }}</div>
                        </div>
                        <div class="space-y-2 ml-11">
                            @foreach ($question->answers as $answer)
                                <label class="flex items-start gap-3 p-3.5 border border-slate-200 rounded-xl hover:border-indigo-400 hover:bg-indigo-50/40 cursor-pointer transition has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" class="mt-0.5 text-indigo-600 focus:ring-indigo-500" required>
                                    <span class="text-slate-700">{{ $answer->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('chapters.show', [$course, $chapter]) }}" class="btn-ghost">Annuler</a>
                    <button class="btn-primary px-6 py-3">
                        Soumettre mes réponses
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
