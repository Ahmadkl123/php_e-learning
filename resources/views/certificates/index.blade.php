<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mes certificats</h1>
            <p class="text-sm text-slate-500 mt-1">Vos preuves de réussite — partagez-les, imprimez-les.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($certificates->isEmpty())
                <div class="card p-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 mb-4">
                        <svg class="w-8 h-8 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 100-6 3 3 0 000 6zm0 0v6m0 0l-3-3m3 3l3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="font-medium text-slate-700">Aucun certificat pour le moment</p>
                    <p class="text-sm text-slate-500 mt-1">Terminez un cours à 100% pour débloquer votre premier certificat.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($certificates as $c)
                        <div class="card card-hover overflow-hidden flex flex-col">
                            <div class="h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
                            <div class="p-6 flex-1">
                                <div class="flex items-start gap-4">
                                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shrink-0 shadow-sm">
                                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 100-6 3 3 0 000 6zm0 0v6m0 0l-3-3m3 3l3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs uppercase tracking-wider text-indigo-600 font-semibold">Certificat de réussite</div>
                                        <h3 class="font-bold text-slate-900 mt-1 leading-snug">{{ $c->course->title }}</h3>
                                        <div class="text-sm text-slate-500 mt-2">par <strong class="text-slate-700">{{ $c->course->formateur->name }}</strong></div>
                                        <div class="text-xs text-slate-400 mt-1">Émis le {{ $c->issued_at->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-xs font-mono text-slate-400">{{ $c->code }}</span>
                                    <a href="{{ route('certificates.show', $c) }}" class="btn-primary text-xs">Voir le certificat →</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">{{ $certificates->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
