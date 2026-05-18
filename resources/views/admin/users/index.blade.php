<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Gestion des utilisateurs</h1>
            <p class="text-sm text-slate-500 mt-1">Modifiez les rôles, recherchez ou supprimez des comptes.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="GET" class="card p-4 mb-6 flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Rechercher (nom ou email)..." class="input pl-10">
                </div>
                <select name="role" class="input md:w-48">
                    <option value="">Tous les rôles</option>
                    @foreach (['admin','formateur','apprenant'] as $r)
                        <option value="{{ $r }}" @selected(($role ?? '') === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                <button class="btn-primary px-6">Filtrer</button>
            </form>

            <div class="card overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Rôle</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Inscrit le</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-6 py-3 text-sm text-slate-400">{{ $user->id }}</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :user="$user" size="md" />
                                        <div>
                                            <div class="font-medium text-slate-800">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3">
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex gap-2 items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="text-sm rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                                            @foreach (['admin','formateur','apprenant'] as $r)
                                                <option value="{{ $r }}" @selected($user->role === $r)>{{ ucfirst($r) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn-primary text-xs">Sauvegarder</button>
                                    </form>
                                </td>
                                <td class="px-6 py-3 text-sm text-slate-500">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-3 text-right">
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-sm text-rose-600 hover:text-rose-800 font-medium">Supprimer</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
