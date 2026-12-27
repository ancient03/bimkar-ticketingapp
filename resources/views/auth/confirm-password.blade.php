<x-guest-layout>
    <x-slot name="title">Konfirmasi Password - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Konfirmasi Password</h1>
        <p class="text-sm text-base-content/60 mt-1">
            Ini adalah area aman. Silakan konfirmasi password Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div class="form-control">
            <label for="password" class="label">
                <span class="label-text font-semibold">Password</span>
            </label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Masukkan password"
                class="input input-bordered w-full @error('password') input-error @enderror"
                required
                autocomplete="current-password"
            />
            @error('password')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Konfirmasi
        </button>
    </form>
</x-guest-layout>
