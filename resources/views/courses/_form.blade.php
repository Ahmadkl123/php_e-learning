@php($course = $course ?? null)

{{-- Cover image uploader (placed first — it's the visual identity of the course) --}}
<div x-data="coverUploader({
        initial: @js($course?->cover_image ? asset('storage/' . $course->cover_image) : null),
        fallback: @js('cover-' . ((($course?->id ?? random_int(1, 1000)) % 6) + 1))
    })">
    <x-input-label value="Image de couverture" />
    <p class="text-xs text-slate-500 mt-0.5 mb-3">Format paysage 16:10 recommandé · JPG / PNG / WEBP · 2 MB max. Si aucune image, un dégradé coloré avec les initiales sera utilisé.</p>

    <div class="grid grid-cols-1 sm:grid-cols-[1fr_220px] gap-4">
        {{-- Preview area --}}
        <div class="aspect-[16/10] rounded-xl ring-1 ring-slate-200 bg-slate-50 overflow-hidden relative group">
            {{-- Newly picked image OR current cover --}}
            <template x-if="preview">
                <img :src="preview" class="w-full h-full object-cover" alt="Aperçu de la couverture" />
            </template>

            {{-- Empty state (no cover) --}}
            <div x-show="!preview" :class="fallback" class="absolute inset-0 flex flex-col items-center justify-center text-white text-center px-4">
                <svg class="w-10 h-10 mb-2 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm font-medium opacity-90">Aucune image — dégradé par défaut</p>
                <p class="text-xs opacity-75 mt-1">Cliquez sur « Choisir une image » →</p>
            </div>

            {{-- Hover overlay with action --}}
            <label for="cover_image" x-show="preview" class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition flex items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer">
                <span class="bg-white/95 text-slate-800 px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    Changer l'image
                </span>
            </label>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col gap-2">
            <label for="cover_image" class="btn-secondary cursor-pointer justify-center">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                <span x-text="preview ? 'Remplacer' : 'Choisir une image'"></span>
            </label>
            <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event)" />

            <button type="button" x-show="preview" @click="clear()"
                    class="btn-ghost text-sm justify-center hover:bg-rose-50 hover:text-rose-700">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                Supprimer l'image
            </button>

            <p class="text-xs text-slate-500 mt-1 text-center">
                <span x-show="!preview">Aucune image sélectionnée</span>
                <span x-show="preview && !file" class="text-slate-600">Image actuelle</span>
                <span x-show="file" class="text-emerald-700 font-medium" x-text="file ? `${file.name} (${(file.size/1024).toFixed(0)} KB)` : ''"></span>
            </p>
        </div>
    </div>

    <input type="hidden" name="remove_cover" :value="remove ? 1 : 0">
    <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
</div>

{{-- Syllabus PDF uploader --}}
<div x-data="syllabusUploader({
        initialUrl: @js($course?->syllabus_path ? asset('storage/' . $course->syllabus_path) : null),
        initialName: @js($course?->syllabus_path ? basename($course->syllabus_path) : null)
    })">
    <x-input-label value="Support de cours (PDF) — optionnel" />
    <p class="text-xs text-slate-500 mt-0.5 mb-3">Document complet, syllabus ou ressource à télécharger par les apprenants. PDF uniquement · 20 MB max.</p>

    <div class="card p-4 flex items-center gap-4"
         :class="hasFile ? 'ring-2 ring-rose-200' : ''">
        <span class="inline-flex items-center justify-center w-14 h-14 rounded-xl shrink-0"
              :class="hasFile ? 'bg-rose-100 text-rose-600' : 'bg-slate-100 text-slate-400'">
            <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </span>

        <div class="flex-1 min-w-0">
            <div x-show="!hasFile" class="text-slate-500 text-sm">Aucun fichier PDF attaché</div>

            <div x-show="hasFile">
                <div class="font-medium text-slate-800 truncate" x-text="displayName"></div>
                <div class="text-xs text-slate-500 mt-0.5">
                    <span x-show="newFile">Nouveau · <span x-text="`${(newFile?.size / 1024).toFixed(0)} KB`"></span></span>
                    <a x-show="!newFile && existingUrl" :href="existingUrl" target="_blank" class="text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-1">
                        Ouvrir le PDF actuel
                        <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="syllabus_pdf" class="btn-secondary cursor-pointer text-xs">
                <span x-text="hasFile ? 'Remplacer' : 'Choisir un PDF'"></span>
            </label>
            <input id="syllabus_pdf" name="syllabus_pdf" type="file" accept="application/pdf" class="sr-only" @change="pick($event)" />
            <button type="button" x-show="hasFile" @click="clear()" class="text-xs text-rose-600 hover:text-rose-800 py-1">
                Supprimer
            </button>
        </div>
    </div>

    <input type="hidden" name="remove_syllabus" :value="remove ? 1 : 0">
    <x-input-error :messages="$errors->get('syllabus_pdf')" class="mt-2" />
</div>

<hr class="border-slate-200">

<div>
    <x-input-label for="title" value="Titre du cours" />
    <x-text-input id="title" name="title" type="text" class="input mt-1" value="{{ old('title', $course?->title) }}" required placeholder="Ex: Introduction au développement web" />
    <x-input-error :messages="$errors->get('title')" class="mt-1" />
</div>

<div>
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="5" class="input mt-1" required placeholder="Décrivez ce que les apprenants vont apprendre...">{{ old('description', $course?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-1" />
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="category" value="Catégorie" />
        <x-text-input id="category" name="category" type="text" class="input mt-1" value="{{ old('category', $course?->category ?? 'Général') }}" required />
        <x-input-error :messages="$errors->get('category')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="level" value="Niveau" />
        <select id="level" name="level" class="input mt-1">
            @foreach (['Débutant', 'Intermédiaire', 'Avancé'] as $lvl)
                <option value="{{ $lvl }}" @selected(old('level', $course?->level) === $lvl)>{{ $lvl }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('level')" class="mt-1" />
    </div>
</div>

<label class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg cursor-pointer">
    <input id="published" name="published" type="checkbox" value="1" @checked(old('published', $course?->published)) class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" />
    <span>
        <span class="block text-sm font-medium text-slate-800">Publier ce cours</span>
        <span class="block text-xs text-slate-500">Visible dans le catalogue public</span>
    </span>
</label>

<script>
    function coverUploader({ initial, fallback }) {
        return {
            file: null,
            original: initial,
            preview: initial,
            remove: false,
            fallback: fallback,
            pick(e) {
                const f = e.target.files[0];
                if (!f) return;
                this.file = f;
                this.remove = false;
                const r = new FileReader();
                r.onload = ev => this.preview = ev.target.result;
                r.readAsDataURL(f);
            },
            clear() {
                this.preview = null;
                this.file = null;
                this.remove = this.original !== null;
                const input = document.getElementById('cover_image');
                if (input) input.value = '';
            },
        };
    }

    function syllabusUploader({ initialUrl, initialName }) {
        return {
            existingUrl: initialUrl,
            existingName: initialName,
            newFile: null,
            remove: false,
            get hasFile() { return this.newFile !== null || (this.existingUrl !== null && !this.remove); },
            get displayName() { return this.newFile ? this.newFile.name : (this.existingName || ''); },
            pick(e) {
                const f = e.target.files[0];
                if (!f) return;
                this.newFile = f;
                this.remove = false;
            },
            clear() {
                this.newFile = null;
                this.remove = this.existingUrl !== null;
                const input = document.getElementById('syllabus_pdf');
                if (input) input.value = '';
            },
        };
    }
</script>
