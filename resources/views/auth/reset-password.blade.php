<x-guest-layout>
    <x-slot name="title">Reset Password - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Reset Password</h1>
        <p class="text-sm text-base-content/60 mt-1">Buat password baru untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-control">
            <label for="email" class="label">
                <span class="label-text font-semibold">Email</span>
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                placeholder="nama@email.com"
                class="input input-bordered w-full @error('email') input-error @enderror"
                required
                autofocus
                autocomplete="username"
            />
            @error('email')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-control">
            <label for="password" class="label">
                <span class="label-text font-semibold">Password Baru</span>
            </label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
                class="input input-bordered w-full @error('password') input-error @enderror"
                required
                autocomplete="new-password"
            />
            @error('password')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-control">
            <label for="password_confirmation" class="label">
                <span class="label-text font-semibold">Konfirmasi Password Baru</span>
            </label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
                class="input input-bordered w-full @error('password_confirmation') input-error @enderror"
                required
                autocomplete="new-password"
            />
            @error('password_confirmation')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Simpan Password Baru
        </button>
    </form>
</x-guest-layout>
