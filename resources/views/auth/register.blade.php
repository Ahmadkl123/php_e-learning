<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Créer votre compte</h1>
        <p class="text-slate-500 text-sm mt-1">Inscrivez-vous gratuitement en quelques secondes.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" class="input mt-1" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Votre nom complet" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="input mt-1" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="vous@exemple.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label value="Je suis..." />
            <div class="mt-1 grid grid-cols-2 gap-2">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="apprenant" class="peer sr-only" {{ old('role', 'apprenant') === 'apprenant' ? 'checked' : '' }}>
                    <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition">
                        <div class="text-2xl">🎓</div>
                        <div class="font-semibold text-slate-800 mt-1">Apprenant</div>
                        <div class="text-xs text-slate-500">Suivre des cours</div>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="formateur" class="peer sr-only" {{ old('role') === 'formateur' ? 'checked' : '' }}>
                    <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition">
                        <div class="text-2xl">📚</div>
                        <div class="font-semibold text-slate-800 mt-1">Formateur</div>
                        <div class="text-xs text-slate-500">Créer des cours</div>
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="input mt-1" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" class="input mt-1" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button class="btn-primary w-full py-2.5 justify-center">Créer mon compte</button>

        <p class="text-sm text-slate-600 text-center pt-2">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Se connecter</a>
        </p>
    </form>
</x-guest-layout>
