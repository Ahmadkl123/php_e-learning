<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mes inscriptions</h1>
            <p class="text-sm text-slate-500 mt-1">Tous les cours auxquels vous êtes inscrit.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($enrollments->isEmpty())
                <div class="card p-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 mb-4">
                        <svg class="w-8 h-8 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <p class="font-medium text-slate-700">Aucun cours pour le moment</p>
                    <p class="text-sm text-slate-500 mt-1 mb-4">Inscrivez-vous à votre premier cours pour commencer.</p>
                    <a href="{{ route('courses.index') }}" class="btn-primary">Parcourir les cours</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($enrollments as $e)
                        <a href="{{ route('courses.show', $e->course) }}" class="card card-hover overflow-hidden flex flex-col group">
                            <div class="aspect-[16/10] cover-{{ ($e->course->id % 6) + 1 }} relative overflow-hidden">
                                @if ($e->course->cover_image)
                                    <img src="{{ asset('storage/' . $e->course->cover_image) }}" alt="" class="w-full h-full object-cover" />
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center text-white">
                                        <span class="text-5xl font-extrabold opacity-90">{{ strtoupper(substr($e->course->title, 0, 2)) }}</span>
                                    </div>
                                @endif
                                @if ($e->completed_at)
                                    <div class="absolute top-3 right-3">
                                        <span class="badge-emerald bg-white/95">✓ Terminé</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="font-bold text-slate-900 group-hover:text-indigo-700 transition-colors leading-snug">{{ $e->course->title }}</h3>
                                <div class="text-xs text-slate-500 mt-2">Par {{ $e->course->formateur->name }}</div>
                                <div class="text-xs text-slate-400 mt-1">Inscrit le {{ $e->enrolled_at?->format('d/m/Y') ?? $e->created_at->format('d/m/Y') }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-8">{{ $enrollments->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
