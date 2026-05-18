<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">Informations du profil</h2>
        <p class="mt-1 text-sm text-slate-500">Mettez à jour votre nom, email, photo de profil et bio.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6"
          x-data="{
              preview: null,
              remove: false,
              pick(e) {
                  const file = e.target.files[0];
                  if (!file) return;
                  this.remove = false;
                  const reader = new FileReader();
                  reader.onload = ev => this.preview = ev.target.result;
                  reader.readAsDataURL(file);
              },
              clear() {
                  this.preview = null;
                  this.remove = true;
                  document.getElementById('avatar').value = '';
              },
          }">
        @csrf
        @method('patch')

        {{-- Avatar uploader --}}
        <div>
            <x-input-label value="Photo de profil" />
            <div class="mt-2 flex items-center gap-5">
                <div class="relative">
                    {{-- Preview of newly picked image --}}
                    <template x-if="preview">
                        <img :src="preview" alt="Aperçu" class="w-20 h-20 rounded-full object-cover ring-2 ring-indigo-500" />
                    </template>
                    {{-- Default: current avatar or initials --}}
                    <div x-show="!preview" :class="remove ? 'opacity-50' : ''">
                        <x-avatar :user="$user" size="2xl" class="ring-2 ring-slate-200" />
                    </div>
                </div>

                <div class="flex-1 space-y-2">
                    <div class="flex flex-wrap gap-2">
                        <label for="avatar" class="btn-secondary cursor-pointer text-sm">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Choisir une image
                        </label>
                        <input id="avatar" name="avatar" type="file" accept="image/*" class="sr-only" @change="pick($event)" />

                        @if ($user->avatar)
                            <button type="button" @click="clear()" x-show="!remove" class="btn-ghost text-sm text-rose-600 hover:bg-rose-50">
                                Supprimer
                            </button>
                            <button type="button" @click="remove = false; preview = null" x-show="remove" class="btn-ghost text-sm">
                                Annuler
                            </button>
                        @endif
                    </div>
                    <input type="hidden" name="remove_avatar" :value="remove ? 1 : 0">
                    <p class="text-xs text-slate-500">JPG, PNG, WEBP ou GIF · max 2 MB · ronde au rendu.</p>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" name="name" type="text" class="input mt-1" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-1" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" name="email" type="email" class="input mt-1" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-1" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-slate-700">
                        Votre adresse email n'est pas vérifiée.
                        <button form="send-verification" class="underline text-sm text-indigo-600 hover:text-indigo-800">
                            Renvoyer l'email de vérification
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-emerald-700">
                            Un nouveau lien de vérification a été envoyé.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="bio" value="Bio (optionnel)" />
            <textarea id="bio" name="bio" rows="3" class="input mt-1" maxlength="1000"
                      placeholder="Quelques mots sur vous...">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-1" :messages="$errors->get('bio')" />
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button class="btn-primary">Enregistrer</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="text-sm text-emerald-700 font-medium inline-flex items-center gap-1">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Enregistré
                </p>
            @endif
        </div>
    </form>
</section>
