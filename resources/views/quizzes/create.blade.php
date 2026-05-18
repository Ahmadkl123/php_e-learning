<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('chapters.show', [$course, $chapter]) }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-700">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                {{ $chapter->title }}
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Créer un quiz</h1>
        </div>
    </x-slot>

    <div class="py-8" x-data="quizBuilder()">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('quizzes.store', [$course, $chapter]) }}" class="card p-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <x-input-label for="title" value="Titre du quiz" />
                        <x-text-input id="title" name="title" type="text" class="input mt-1" value="{{ old('title', 'Quiz du chapitre') }}" required />
                    </div>

                    <div>
                        <x-input-label for="passing_score" value="Score min. (%)" />
                        <x-text-input id="passing_score" name="passing_score" type="number" min="1" max="100" class="input mt-1" value="{{ old('passing_score', 60) }}" required />
                    </div>
                </div>

                <hr class="border-slate-200">

                <template x-for="(q, qi) in questions" :key="qi">
                    <div class="border border-slate-200 rounded-xl p-5 space-y-3 bg-slate-50/30">
                        <div class="flex justify-between items-center">
                            <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 text-sm" x-text="qi+1"></span>
                                <span>Question</span>
                            </span>
                            <button type="button" class="text-rose-600 hover:text-rose-800 text-sm font-medium" @click="questions.splice(qi, 1)" x-show="questions.length > 1">Supprimer</button>
                        </div>

                        <input :name="`questions[${qi}][text]`" type="text" placeholder="Énoncé de la question" class="input" required>

                        <div class="text-xs text-slate-500">Cochez la bonne réponse :</div>
                        <template x-for="(a, ai) in q.answers" :key="ai">
                            <div class="flex items-center gap-2">
                                <input type="radio" :name="`questions[${qi}][correct]`" :value="ai" :checked="ai === 0" required class="text-indigo-600 focus:ring-indigo-500">
                                <input :name="`questions[${qi}][answers][${ai}][text]`" type="text" :placeholder="`Réponse ${ai+1}`" class="input flex-1" required>
                                <button type="button" class="text-rose-500 hover:text-rose-700 w-8 h-8" @click="q.answers.splice(ai, 1)" x-show="q.answers.length > 2">×</button>
                            </div>
                        </template>

                        <button type="button" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium" @click="q.answers.push({})">+ Ajouter une réponse</button>
                    </div>
                </template>

                <button type="button" class="w-full bg-slate-50 hover:bg-slate-100 py-3 rounded-xl text-sm font-medium text-slate-700 transition border border-dashed border-slate-300" @click="addQuestion()">+ Ajouter une question</button>

                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <a href="{{ route('courses.show', $course) }}" class="btn-ghost">Annuler</a>
                    <button class="btn-primary px-6">Créer le quiz</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function quizBuilder() {
            return {
                questions: [{ answers: [{}, {}] }],
                addQuestion() { this.questions.push({ answers: [{}, {}] }); },
            };
        }
    </script>
</x-app-layout>
