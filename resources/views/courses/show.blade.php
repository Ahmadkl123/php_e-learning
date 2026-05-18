<x-app-layout>
    {{-- Course hero --}}
    <section class="bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-700 mb-4">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour au catalogue
                </a>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="badge-indigo">{{ $course->category }}</span>
                    <span class="badge-slate">{{ $course->level }}</span>
                    @unless ($course->published)
                        <span class="badge-amber">Brouillon</span>
                    @endunless
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $course->title }}</h1>
                <p class="text-slate-600 mt-4 whitespace-pre-line">{{ $course->description }}</p>

                <div class="mt-6 flex items-center gap-3 pt-6 border-t border-slate-100">
                    <x-avatar :user="$course->formateur" size="lg" />
                    <div>
                        <div class="text-xs text-slate-500">Formateur</div>
                        <div class="font-semibold text-slate-800">{{ $course->formateur->name }}</div>
                        @if ($course->formateur->bio)
                            <div class="text-xs text-slate-500 mt-0.5">{{ \Illuminate\Support\Str::limit($course->formateur->bio, 80) }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="aspect-[16/10] cover-{{ ($course->id % 6) + 1 }} relative overflow-hidden rounded-2xl shadow-xl shadow-slate-900/10">
                    @if ($course->cover_image)
                        <img src="{{ asset('storage/' . $course->cover_image) }}" alt="{{ $course->title }}" class="w-full h-full object-cover" />
                    @else
                        <div class="absolute inset-0 flex items-center justify-center text-white">
                            <span class="text-6xl font-extrabold tracking-tight opacity-90">{{ strtoupper(substr($course->title, 0, 2)) }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                {{-- Chapters --}}
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Programme du cours</h2>
                            <p class="text-sm text-slate-500">{{ $course->chapters->count() }} chapitre(s) · {{ $course->chapters->whereNotNull('quiz')->count() }} quiz</p>
                        </div>
                        @auth
                            @if (auth()->id() === $course->formateur_id || auth()->user()->isAdmin())
                                <a href="{{ route('chapters.create', $course) }}" class="btn-primary text-xs">+ Chapitre</a>
                            @endif
                        @endauth
                    </div>

                    @if ($course->chapters->isEmpty())
                        <div class="text-center py-12 text-slate-500">
                            <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <p class="text-sm">Aucun chapitre publié pour le moment.</p>
                        </div>
                    @else
                        <ol class="space-y-2">
                            @foreach ($course->chapters as $chap)
                                <li>
                                    @php
                                        $canRead = auth()->check() && ($isEnrolled || auth()->id() === $course->formateur_id || auth()->user()->isAdmin());
                                    @endphp
                                    <div class="group flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/30 transition">
                                        <span class="inline-flex shrink-0 items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-600 font-bold text-sm group-hover:bg-indigo-100 group-hover:text-indigo-700 transition">
                                            {{ str_pad($chap->position, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="flex-1 min-w-0">
                                            <div class="font-semibold text-slate-800 truncate">{{ $chap->title }}</div>
                                            <div class="flex items-center gap-3 text-xs text-slate-500 mt-0.5">
                                                @if ($chap->quiz)
                                                    <span class="inline-flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                                        Quiz · {{ $chap->quiz->passing_score }}%
                                                    </span>
                                                @endif
                                                @if ($chap->pdf_path)
                                                    <span class="inline-flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        PDF
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        @if ($canRead)
                                            <a href="{{ route('chapters.show', [$course, $chap]) }}" class="btn-secondary text-xs">Ouvrir</a>
                                        @else
                                            <span class="text-slate-400 text-xs inline-flex items-center gap-1">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                Verrouillé
                                            </span>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="card p-6 lg:sticky lg:top-20">
                    @auth
                        @if ($isEnrolled)
                            <div class="text-center mb-5">
                                <div class="text-xs uppercase tracking-wider text-slate-500 font-medium">Votre progression</div>
                                <div class="text-4xl font-extrabold text-slate-900 mt-1">{{ $progression }}<span class="text-xl text-slate-400">%</span></div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 mt-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2.5 rounded-full transition-all duration-500" style="width: {{ $progression }}%"></div>
                                </div>
                            </div>

                            @if ($progression >= 100)
                                <form method="POST" action="{{ route('enrollments.certificate', $course) }}">
                                    @csrf
                                    <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white py-3 rounded-lg hover:opacity-95 font-semibold shadow-sm shadow-emerald-500/20 inline-flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        Obtenir mon certificat
                                    </button>
                                </form>
                            @else
                                <p class="text-sm text-slate-500 text-center mb-3">Continuez votre apprentissage pour débloquer le certificat.</p>
                            @endif

                            <form method="POST" action="{{ route('enrollments.destroy', $course) }}" class="mt-3"
                                  onsubmit="return confirm('Confirmer la désinscription ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-sm text-slate-400 hover:text-rose-600">Se désinscrire</button>
                            </form>
                        @elseif (auth()->id() === $course->formateur_id || auth()->user()->isAdmin())
                            <div class="space-y-2">
                                <div class="text-xs uppercase tracking-wider text-slate-500 font-medium mb-1">Gestion du cours</div>
                                <a href="{{ route('courses.edit', $course) }}" class="btn-primary w-full">Modifier le cours</a>
                                <a href="{{ route('chapters.create', $course) }}" class="btn-secondary w-full">+ Ajouter un chapitre</a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                      onsubmit="return confirm('Supprimer ce cours et tous ses chapitres ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-full text-sm text-slate-400 hover:text-rose-600 py-2 mt-2">Supprimer le cours</button>
                                </form>
                            </div>
                        @else
                            <div class="text-center mb-4">
                                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-50 mb-3">
                                    <svg class="w-7 h-7 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                </div>
                                <div class="font-semibold text-slate-900">Prêt à commencer ?</div>
                                <p class="text-sm text-slate-500 mt-1">Inscrivez-vous gratuitement pour accéder à tout le contenu.</p>
                            </div>
                            <form method="POST" action="{{ route('enrollments.store', $course) }}">
                                @csrf
                                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg hover:opacity-95 font-semibold shadow-sm shadow-indigo-600/20">
                                    M'inscrire à ce cours
                                </button>
                            </form>
                        @endif
                    @else
                        <div class="text-center mb-4">
                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-50 mb-3">
                                <svg class="w-7 h-7 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </div>
                            <div class="font-semibold text-slate-900">Connectez-vous pour vous inscrire</div>
                        </div>
                        <a href="{{ route('login') }}" class="btn-primary w-full justify-center">
                            Se connecter
                        </a>
                        <a href="{{ route('register') }}" class="btn-secondary w-full justify-center mt-2">
                            Créer un compte
                        </a>
                    @endauth
                </div>

                @if ($course->syllabus_path)
                    <a href="{{ asset('storage/' . $course->syllabus_path) }}" target="_blank"
                       class="card card-hover p-4 flex items-center gap-3 group">
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-rose-100 text-rose-600 shrink-0 group-hover:bg-rose-200 transition">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs text-slate-500">Support de cours</div>
                            <div class="font-semibold text-slate-800 group-hover:text-rose-700 transition truncate">Télécharger le PDF</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endif

                <div class="card p-6">
                    <h3 class="font-semibold text-slate-900 mb-4">À propos du cours</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Chapitres
                            </dt>
                            <dd class="font-semibold text-slate-800">{{ $course->chapters->count() }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Quiz
                            </dt>
                            <dd class="font-semibold text-slate-800">{{ $course->chapters->whereNotNull('quiz')->count() }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Apprenants inscrits
                            </dt>
                            <dd class="font-semibold text-slate-800">{{ $course->enrollments()->count() }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Créé le
                            </dt>
                            <dd class="font-semibold text-slate-800">{{ $course->created_at->format('d/m/Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
