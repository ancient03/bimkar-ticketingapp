<x-guest-layout>
    <x-slot name="title">Lupa Password - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Lupa Password</h1>
        <p class="text-sm text-base-content/60 mt-1">
            Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success text-sm mb-4">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
            />
            @error('email')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Kirim Tautan Reset Password
        </button>

        <p class="text-center text-sm text-base-content/70 pt-2">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="link link-primary font-semibold">Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>
