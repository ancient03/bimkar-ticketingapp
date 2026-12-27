<section>
    <header class="mb-6">
        <h3 class="text-lg font-bold">Perbarui Password</h3>
        <p class="mt-1 text-sm text-base-content/60">
            Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4 max-w-xl">
        @csrf
        @method('put')

        <div class="form-control">
            <label for="update_password_current_password" class="label">
                <span class="label-text font-semibold">Password Saat Ini</span>
            </label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="input input-bordered w-full @if($errors->updatePassword->has('current_password')) input-error @endif"
                autocomplete="current-password"
            />
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @endforeach
        </div>

        <div class="form-control">
            <label for="update_password_password" class="label">
                <span class="label-text font-semibold">Password Baru</span>
            </label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                class="input input-bordered w-full @if($errors->updatePassword->has('password')) input-error @endif"
                autocomplete="new-password"
            />
            @foreach ($errors->updatePassword->get('password') as $message)
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @endforeach
        </div>

        <div class="form-control">
            <label for="update_password_password_confirmation" class="label">
                <span class="label-text font-semibold">Konfirmasi Password Baru</span>
            </label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="input input-bordered w-full @if($errors->updatePassword->has('password_confirmation')) input-error @endif"
                autocomplete="new-password"
            />
            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <p class="text-error text-xs mt-1">{{ $message }}</p>
            @endforeach
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="btn btn-primary">Simpan</button>

            @if (session('status') === 'password-updated')
                <span class="text-sm text-success font-medium">Tersimpan.</span>
            @endif
        </div>
    </form>
</section>
