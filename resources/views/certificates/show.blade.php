<x-app-layout>
    <div class="py-10 print:py-0 print:bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between items-center print:hidden">
                <a href="{{ route('certificates.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-600 hover:text-slate-900">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Mes certificats
                </a>
                <button onclick="window.print()" class="btn-primary">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Imprimer / PDF
                </button>
            </div>

            <div class="relative bg-white rounded-2xl shadow-2xl shadow-slate-900/10 overflow-hidden print:shadow-none print:rounded-none">
                {{-- Decorative top gradient bar --}}
                <div class="h-3 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

                <div class="relative p-10 sm:p-16">
                    {{-- Watermark pattern --}}
                    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(circle, #4f46e5 1px, transparent 1px); background-size: 20px 20px;"></div>

                    <div class="relative text-center">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 shadow-lg shadow-indigo-500/30 mb-6">
                            <svg class="w-10 h-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 100-6 3 3 0 000 6zm0 0v6m0 0l-3-3m3 3l3-3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>

                        <div class="uppercase tracking-[0.3em] text-xs text-slate-500 font-semibold">E-Learning UPF</div>
                        <div class="uppercase tracking-[0.2em] text-base text-indigo-600 font-bold mt-1">Certificat de réussite</div>

                        <div class="mt-10 mb-3 text-sm text-slate-500 uppercase tracking-wider">Décerné à</div>
                        <div class="text-4xl sm:text-5xl font-serif font-bold text-slate-900 italic">{{ $certificate->user->name }}</div>

                        <div class="mt-10 max-w-2xl mx-auto">
                            <p class="text-slate-600">pour avoir suivi et complété avec succès le cours</p>
                            <p class="text-2xl sm:text-3xl font-bold mt-3 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">{{ $certificate->course->title }}</p>
                            <p class="text-slate-600 mt-3">dispensé par <strong class="text-slate-800">{{ $certificate->course->formateur->name }}</strong></p>
                        </div>

                        <div class="mt-12 grid grid-cols-2 gap-12 max-w-xl mx-auto text-sm">
                            <div>
                                <div class="border-t-2 border-slate-300 pt-3">
                                    <div class="text-xs text-slate-500 uppercase tracking-wider">Date d'émission</div>
                                    <div class="font-bold text-slate-800 mt-1">{{ $certificate->issued_at->translatedFormat('d F Y') }}</div>
                                </div>
                            </div>
                            <div>
                                <div class="border-t-2 border-slate-300 pt-3">
                                    <div class="text-xs text-slate-500 uppercase tracking-wider">Code de vérification</div>
                                    <div class="font-mono font-bold text-slate-800 mt-1 text-xs">{{ $certificate->code }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 text-xs text-slate-400">
                            Vérifiez l'authenticité de ce certificat sur :<br>
                            <span class="font-mono">{{ route('certificates.verify', $certificate->code) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Decorative bottom gradient bar --}}
                <div class="h-3 bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500"></div>
            </div>
        </div>
    </div>
</x-app-layout>
