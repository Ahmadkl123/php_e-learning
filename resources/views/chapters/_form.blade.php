@php($chapter = $chapter ?? null)

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="md:col-span-2">
        <x-input-label for="title" value="Titre du chapitre" />
        <x-text-input id="title" name="title" type="text" class="input mt-1" value="{{ old('title', $chapter?->title) }}" required placeholder="Ex: Introduction aux variables" />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="position" value="Position (ordre)" />
        <x-text-input id="position" name="position" type="number" min="1" class="input mt-1" value="{{ old('position', $chapter?->position) }}" placeholder="1" />
        <x-input-error :messages="$errors->get('position')" class="mt-1" />
    </div>
</div>

<div>
    <x-input-label for="content" value="Contenu pédagogique" />
    <textarea id="content" name="content" rows="12" class="input mt-1 font-mono text-sm" required placeholder="Rédigez le contenu du chapitre... (vous pouvez utiliser plusieurs paragraphes)">{{ old('content', $chapter?->content) }}</textarea>
    <p class="text-xs text-slate-500 mt-1">Astuce : les sauts de ligne sont préservés à l'affichage.</p>
    <x-input-error :messages="$errors->get('content')" class="mt-1" />
</div>

<div>
    <x-input-label for="pdf" value="PDF d'accompagnement (optionnel, max 10MB)" />
    <input id="pdf" name="pdf" type="file" accept="application/pdf" class="mt-1 block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100" />
    <x-input-error :messages="$errors->get('pdf')" class="mt-1" />
    @if ($chapter?->pdf_path)
        <a href="{{ asset('storage/' . $chapter->pdf_path) }}" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800 mt-2 inline-flex items-center gap-1">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            PDF actuel
        </a>
    @endif
</div>
