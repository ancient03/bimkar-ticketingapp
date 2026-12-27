<x-guest-layout>
    <x-slot name="title">Daftar - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Buat Akun Baru</h1>
        <p class="text-sm text-base-content/60 mt-1">Daftar sekarang untuk mulai memesan tiket event favoritmu.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div class="form-control">
            <label for="name" class="label">
                <span class="label-text font-semibold">Nama Lengkap</span>
            </label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                class="input input-bordered w-full @error('name') input-error @enderror"
                required
                autofocus
                autocomplete="name"
            />
            @error('name')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="form-control">
            <label for="email" class="label">
                <span class="label-text font-semibold">Email</span>
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                class="input input-bordered w-full @error('email') input-error @enderror"
                required
                autocomplete="username"
            />
            @error('email')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-control">
            <label for="password" class="label">
                <span class="label-text font-semibold">Password</span>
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
                <span class="label-text font-semibold">Konfirmasi Password</span>
            </label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password"
                class="input input-bordered w-full @error('password_confirmation') input-error @enderror"
                required
                autocomplete="new-password"
            />
            @error('password_confirmation')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full mt-2">
            Daftar
        </button>

        <p class="text-center text-sm text-base-content/70 pt-2">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="link link-primary font-semibold">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
