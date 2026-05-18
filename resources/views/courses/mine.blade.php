<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Mes cours créés</h1>
                <p class="text-sm text-slate-500 mt-1">Gérez les cours dont vous êtes le formateur.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="btn-primary">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouveau cours
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($courses->isEmpty())
                <div class="card p-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 mb-4">
                        <svg class="w-8 h-8 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="font-medium text-slate-700">Aucun cours créé</p>
                    <p class="text-sm text-slate-500 mt-1 mb-4">Créez votre premier cours pour commencer à enseigner.</p>
                    <a href="{{ route('courses.create') }}" class="btn-primary">+ Créer un cours</a>
                </div>
            @else
                <div class="card overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Cours</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Catégorie</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Chapitres</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Inscrits</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @foreach ($courses as $course)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex shrink-0 items-center justify-center w-10 h-10 rounded-lg cover-{{ ($course->id % 6) + 1 }} text-white font-bold text-sm">{{ strtoupper(substr($course->title, 0, 1)) }}</span>
                                            <a href="{{ route('courses.show', $course) }}" class="font-medium text-slate-800 hover:text-indigo-700">{{ $course->title }}</a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-slate-600">{{ $course->category }}</td>
                                    <td class="px-6 py-3 text-sm text-center font-medium">{{ $course->chapters_count }}</td>
                                    <td class="px-6 py-3 text-sm text-center font-medium">{{ $course->enrollments_count }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @if ($course->published)
                                            <span class="badge-emerald">Publié</span>
                                        @else
                                            <span class="badge-amber">Brouillon</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('courses.edit', $course) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Modifier →</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $courses->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
