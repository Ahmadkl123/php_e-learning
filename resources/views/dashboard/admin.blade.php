<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="text-xs uppercase tracking-wider text-indigo-600 font-semibold">Administrateur</div>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Tableau de bord</h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="card p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Utilisateurs</div>
                            <div class="text-3xl font-bold mt-1 text-slate-900">{{ $usersCount }}</div>
                        </div>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                    </div>
                </div>
                <div class="card p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Cours</div>
                            <div class="text-3xl font-bold mt-1 text-slate-900">{{ $coursesCount }}</div>
                        </div>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-sky-100 text-sky-600">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </span>
                    </div>
                </div>
                <div class="card p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Inscriptions</div>
                            <div class="text-3xl font-bold mt-1 text-slate-900">{{ $enrollmentsCount }}</div>
                        </div>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-purple-100 text-purple-600">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </span>
                    </div>
                </div>
                <div class="card p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Certificats</div>
                            <div class="text-3xl font-bold mt-1 text-slate-900">{{ $certificatesCount }}</div>
                        </div>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-semibold text-slate-900">Derniers utilisateurs</h2>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Voir tout →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($recentUsers as $u)
                            <li class="py-3 flex items-center gap-3 text-sm">
                                <x-avatar :user="$u" size="md" />
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium text-slate-800 truncate">{{ $u->name }}</div>
                                    <div class="text-xs text-slate-500 truncate">{{ $u->email }}</div>
                                </div>
                                <span class="badge-slate capitalize">{{ $u->role }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-semibold text-slate-900">Derniers cours</h2>
                        <a href="{{ route('courses.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Voir tout →</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($recentCourses as $c)
                            <li class="py-3 flex items-center gap-3 text-sm">
                                <span class="inline-flex shrink-0 items-center justify-center w-10 h-10 rounded-lg cover-{{ ($c->id % 6) + 1 }} text-white font-bold">{{ strtoupper(substr($c->title, 0, 1)) }}</span>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('courses.show', $c) }}" class="font-medium text-slate-800 hover:text-indigo-700 truncate block">{{ $c->title }}</a>
                                    <div class="text-xs text-slate-500">par {{ $c->formateur->name }}</div>
                                </div>
                                @if ($c->published)
                                    <span class="badge-emerald">Publié</span>
                                @else
                                    <span class="badge-amber">Brouillon</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
