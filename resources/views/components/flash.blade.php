@if (session('success') || session('error') || session('status'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4"
         x-data="{ show: true }"
         x-show="show"
         x-transition.opacity>
        @if (session('success'))
            <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 mb-2 shadow-sm">
                <svg class="w-5 h-5 mt-0.5 text-emerald-600 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span class="flex-1 text-sm font-medium">{{ session('success') }}</span>
                <button @click="show = false" class="text-emerald-600 hover:text-emerald-800">×</button>
            </div>
        @endif
        @if (session('error'))
            <div class="flex items-start gap-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl px-4 py-3 mb-2 shadow-sm">
                <svg class="w-5 h-5 mt-0.5 text-rose-600 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <span class="flex-1 text-sm font-medium">{{ session('error') }}</span>
                <button @click="show = false" class="text-rose-600 hover:text-rose-800">×</button>
            </div>
        @endif
        @if (session('status'))
            <div class="flex items-start gap-3 bg-sky-50 border border-sky-200 text-sky-800 rounded-xl px-4 py-3 mb-2 shadow-sm">
                <svg class="w-5 h-5 mt-0.5 text-sky-600 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd"/></svg>
                <span class="flex-1 text-sm font-medium">{{ session('status') }}</span>
                <button @click="show = false" class="text-sky-600 hover:text-sky-800">×</button>
            </div>
        @endif
    </div>
@endif
