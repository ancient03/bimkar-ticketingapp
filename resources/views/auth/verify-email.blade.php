<x-guest-layout>
    <x-slot name="title">Verifikasi Email - {{ config('app.name', 'Ticketing App') }}</x-slot>

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold">Verifikasi Email</h1>
        <p class="text-sm text-base-content/60 mt-1">
            Terima kasih telah mendaftar! Silakan verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success text-sm mb-4">
            <span>Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.</span>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="btn btn-primary w-full">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="btn btn-ghost text-error w-full">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
