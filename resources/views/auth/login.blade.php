<x-guest-layout>
    <x-slot name="title">Masuk - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Masuk ke Akun</h1>
        <p class="text-sm text-base-content/60 mt-1">Silakan masuk untuk memesan tiket dan mengelola akun Anda.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success text-sm mb-4">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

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
                autofocus
                autocomplete="username"
            />
            @error('email')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-control">
            <div class="flex items-center justify-between">
                <label for="password" class="label">
                    <span class="label-text font-semibold">Password</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link link-primary text-xs">
                        Lupa password?
                    </a>
                @endif
            </div>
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

        <!-- Remember Me -->
        <div class="form-control">
            <label for="remember_me" class="label cursor-pointer justify-start gap-2">
                <input id="remember_me" type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm" />
                <span class="label-text text-sm">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Masuk
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-base-content/70 pt-2">
                Belum punya akun?
                <a href="{{ route('register') }}" class="link link-primary font-semibold">Daftar sekarang</a>
            </p>
        @endif
    </form>
</x-guest-layout>
