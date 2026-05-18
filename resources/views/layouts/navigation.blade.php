<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold shadow-sm shadow-indigo-500/30 group-hover:shadow-indigo-500/50 transition-shadow">EL</span>
                        <span class="font-bold text-slate-800 hidden sm:inline tracking-tight">E-Learning <span class="text-indigo-600">UPF</span></span>
                    </a>
                </div>

                <div class="hidden md:flex items-center md:ms-8 gap-1">
                    <a href="{{ route('courses.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('courses.index') ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600 hover:bg-slate-100' }}">
                        Catalogue
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600 hover:bg-slate-100' }}">
                            Tableau de bord
                        </a>

                        @if(auth()->user()->isApprenant())
                            <a href="{{ route('enrollments.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('enrollments.index') ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600 hover:bg-slate-100' }}">
                                Mes cours
                            </a>
                            <a href="{{ route('certificates.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('certificates.index') ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600 hover:bg-slate-100' }}">
                                Certificats
                            </a>
                        @endif

                        @if(auth()->user()->isFormateur() || auth()->user()->isAdmin())
                            <a href="{{ route('courses.mine') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('courses.mine') ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600 hover:bg-slate-100' }}">
                                Mes cours créés
                            </a>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users.*') ? 'text-indigo-700 bg-indigo-50' : 'text-slate-600 hover:bg-slate-100' }}">
                                Utilisateurs
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden md:flex md:items-center gap-3">
                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-slate-100 transition">
                                <x-avatar :user="auth()->user()" size="sm" class="shadow-sm" />
                                <div class="text-left hidden lg:block">
                                    <div class="text-sm font-medium text-slate-800 leading-tight">{{ Str::limit(Auth::user()->name, 18) }}</div>
                                    <div class="text-xs text-slate-500 capitalize leading-tight">{{ auth()->user()->role }}</div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <div class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                            </div>
                            <x-dropdown-link :href="route('profile.edit')">Mon profil</x-dropdown-link>
                            <div class="border-t border-slate-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Se déconnecter
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-slate-600 hover:text-slate-900 font-medium">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-primary">
                        Inscription
                    </a>
                @endauth
            </div>

            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-slate-100">
        <div class="py-3 px-4 space-y-1">
            <a href="{{ route('courses.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('courses.index') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">Catalogue</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">Tableau de bord</a>
                @if(auth()->user()->isApprenant())
                    <a href="{{ route('enrollments.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Mes cours</a>
                    <a href="{{ route('certificates.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Certificats</a>
                @endif
                @if(auth()->user()->isFormateur() || auth()->user()->isAdmin())
                    <a href="{{ route('courses.mine') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Mes cours créés</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Utilisateurs</a>
                @endif
            @endauth
        </div>

        @auth
            <div class="py-3 px-4 border-t border-slate-100">
                <div class="flex items-center gap-3 mb-3">
                    <x-avatar :user="auth()->user()" size="lg" />
                    <div>
                        <div class="text-sm font-medium text-slate-800">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Mon profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">Se déconnecter</a>
                </form>
            </div>
        @else
            <div class="py-3 px-4 border-t border-slate-100 flex gap-3">
                <a href="{{ route('login') }}" class="btn-secondary flex-1 text-center">Connexion</a>
                <a href="{{ route('register') }}" class="btn-primary flex-1 text-center">Inscription</a>
            </div>
        @endauth
    </div>
</nav>
