<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('chapters.show', [$course, $chapter]) }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-700">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                {{ $chapter->title }}
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Modifier le chapitre</h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('chapters.update', [$course, $chapter]) }}" enctype="multipart/form-data" class="card p-6 space-y-5">
                @csrf
                @method('PUT')
                @include('chapters._form', ['chapter' => $chapter])
                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <a href="{{ route('chapters.show', [$course, $chapter]) }}" class="btn-ghost">Annuler</a>
                    <button class="btn-primary px-6">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
