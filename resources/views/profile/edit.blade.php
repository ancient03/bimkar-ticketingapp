<x-app-layout>
    <x-slot name="title">Profil Saya - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">Profil Saya</h2>
        <p class="text-sm text-base-content/60 mt-1">Kelola informasi akun, password, dan keamanan akun Anda.</p>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 py-8 space-y-6 max-w-4xl">
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
