<x-app-layout>
    <div class="py-16">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
                <div class="p-8 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-100 mb-4">
                        <svg class="w-8 h-8 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900">Certificat authentique</h1>
                    <p class="text-slate-500 mt-2">Ce certificat a bien été émis par notre plateforme.</p>
                </div>
                <div class="border-t border-slate-100 p-8">
                    <dl class="space-y-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Apprenant</dt>
                            <dd class="font-semibold text-slate-800">{{ $certificate->user->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Cours</dt>
                            <dd class="font-semibold text-slate-800 text-right">{{ $certificate->course->title }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Formateur</dt>
                            <dd class="text-slate-700">{{ $certificate->course->formateur->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Date d'émission</dt>
                            <dd class="text-slate-700">{{ $certificate->issued_at->format('d/m/Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Code</dt>
                            <dd class="font-mono text-slate-700">{{ $certificate->code }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
