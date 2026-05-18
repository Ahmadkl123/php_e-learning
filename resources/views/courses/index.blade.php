<x-app-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden gradient-mesh border-b border-slate-200/60">
        <div class="absolute inset-0 bg-gradient-to-b from-white/0 via-white/30 to-slate-50"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 bg-white/80 ring-1 ring-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-medium mb-5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                    Plateforme e-learning — UPF GINFO3
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.05]">
                    Apprenez. Progressez.<br />
                    <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">Certifiez vos compétences.</span>
                </h1>
                <p class="mt-6 text-lg text-slate-600 max-w-2xl">
                    Suivez des formations conçues par nos enseignants, validez vos acquis avec des quiz et obtenez un certificat à la fin de chaque cours.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#catalogue" class="btn-primary px-6 py-3 text-base">
                        Explorer le catalogue
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn-secondary px-6 py-3 text-base">Créer un compte gratuit</a>
                    @endguest
                </div>

                <div class="mt-10 flex flex-wrap gap-8 text-sm">
                    <div>
                        <div class="text-3xl font-bold text-slate-900">{{ \App\Models\Course::where('published',true)->count() }}</div>
                        <div class="text-slate-500">Cours disponibles</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-slate-900">{{ \App\Models\Chapter::count() }}</div>
                        <div class="text-slate-500">Chapitres pédagogiques</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-slate-900">{{ \App\Models\User::where('role','apprenant')->count() }}</div>
                        <div class="text-slate-500">Apprenants inscrits</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="catalogue" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Catalogue des cours</h2>
                    <p class="text-slate-500 text-sm">{{ $courses->total() }} cours · trouvez la formation qui vous correspond.</p>
                </div>
                @auth
                    @if(auth()->user()->isFormateur() || auth()->user()->isAdmin())
                        <a href="{{ route('courses.create') }}" class="btn-primary">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Nouveau cours
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Search bar --}}
            <form method="GET" class="card p-4 mb-4 flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Rechercher un cours, une compétence..." class="input pl-10" />
                </div>
                <button class="btn-primary px-6">Rechercher</button>
                @if (request()->hasAny(['q', 'category']))
                    <a href="{{ route('courses.index') }}" class="btn-ghost">Réinitialiser</a>
                @endif
            </form>

            {{-- Category pills --}}
            @if ($categories->isNotEmpty())
                <div class="flex flex-wrap gap-2 mb-8">
                    <a href="{{ route('courses.index', request()->except('category')) }}"
                       class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ empty($category) ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                        Toutes les catégories
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('courses.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                           class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ ($category ?? '') === $cat ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($courses->isEmpty())
                <div class="card p-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-100 mb-4">
                        <svg class="w-8 h-8 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-slate-600 font-medium">Aucun cours ne correspond à votre recherche</p>
                    <p class="text-sm text-slate-400 mt-1">Essayez d'autres mots-clés ou réinitialisez les filtres.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($courses as $course)
                        <a href="{{ route('courses.show', $course) }}" class="card card-hover overflow-hidden flex flex-col group">
                            <div class="aspect-[16/10] cover-{{ ($course->id % 6) + 1 }} relative overflow-hidden">
                                @if ($course->cover_image)
                                    <img src="{{ asset('storage/' . $course->cover_image) }}" alt="{{ $course->title }}" class="w-full h-full object-cover" />
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center text-white">
                                        <span class="text-5xl font-extrabold tracking-tight opacity-90">{{ strtoupper(substr($course->title, 0, 2)) }}</span>
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
                                @endif
                                <div class="absolute top-3 left-3 flex gap-1.5">
                                    <span class="badge-indigo bg-white/95">{{ $course->category }}</span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="badge-slate bg-white/95">{{ $course->level }}</span>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="font-bold text-slate-900 group-hover:text-indigo-700 transition-colors leading-snug">{{ $course->title }}</h3>
                                <p class="text-sm text-slate-500 mt-2 line-clamp-2 flex-1">{{ \Illuminate\Support\Str::limit(strip_tags($course->description), 110) }}</p>
                                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <x-avatar :user="$course->formateur" size="xs" />
                                        <span class="text-slate-600 font-medium">{{ $course->formateur->name }}</span>
                                    </div>
                                    <span class="text-slate-500 flex items-center gap-1">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        {{ $course->chapters_count }} ch.
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $courses->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
