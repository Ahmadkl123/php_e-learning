<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <x-avatar :user="auth()->user()" size="xl" class="shadow-sm shadow-indigo-500/30" />
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Mon profil</h1>
                <p class="text-sm text-slate-500">Gérez vos informations et la sécurité de votre compte.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card p-6 sm:p-8 border-l-4 border-rose-400">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
