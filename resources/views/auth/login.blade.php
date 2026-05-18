<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Bon retour !</h1>
        <p class="text-slate-500 text-sm mt-1">Connectez-vous pour accéder à votre tableau de bord.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="input mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="vous@exemple.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" />
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-indigo-600 hover:text-indigo-800">Oublié ?</a>
                @endif
            </div>
            <x-text-input id="password" class="input mt-1" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <label for="remember_me" class="flex items-center cursor-pointer">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
            <span class="ms-2 text-sm text-slate-600">Se souvenir de moi</span>
        </label>

        <button class="btn-primary w-full py-2.5 justify-center">Se connecter</button>

        <p class="text-sm text-slate-600 text-center pt-2">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Créer un compte</a>
        </p>
    </form>
</x-guest-layout>
