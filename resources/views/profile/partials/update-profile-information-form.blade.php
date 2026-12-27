<section>
    <header class="mb-6">
        <h3 class="text-lg font-bold">Informasi Profil</h3>
        <p class="mt-1 text-sm text-base-content/60">
            Perbarui informasi nama dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4 max-w-xl">
        @csrf
        @method('patch')

        <div class="form-control">
            <label for="name" class="label">
                <span class="label-text font-semibold">Nama Lengkap</span>
            </label>
            <input
                id="name"
                name="name"
                type="text"
                class="input input-bordered w-full @error('name') input-error @enderror"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            />
            @error('name')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-control">
            <label for="email" class="label">
                <span class="label-text font-semibold">Email</span>
            </label>
            <input
                id="email"
                name="email"
                type="email"
                class="input input-bordered w-full @error('email') input-error @enderror"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            />
            @error('email')
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <div class="alert alert-warning text-sm">
                        <span>
                            Email Anda belum terverifikasi.
                            <button form="send-verification" class="link font-semibold ml-1">
                                Kirim ulang email verifikasi
                            </button>
                        </span>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-success">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="btn btn-primary">Simpan</button>

            @if (session('status') === 'profile-updated')
                <span class="text-sm text-success font-medium">Tersimpan.</span>
            @endif
        </div>
    </form>
</section>
