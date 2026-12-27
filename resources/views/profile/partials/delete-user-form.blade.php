<section class="space-y-4">
    <header>
        <h3 class="text-lg font-bold text-error">Hapus Akun</h3>
        <p class="mt-1 text-sm text-base-content/60">
            Setelah akun dihapus, seluruh data dan riwayat Anda akan dihapus secara permanen.
        </p>
    </header>

    <button type="button" class="btn btn-error btn-outline" onclick="delete_account_modal.showModal()">
        Hapus Akun
    </button>

    <dialog id="delete_account_modal" class="modal" @if($errors->userDeletion->isNotEmpty()) open @endif>
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-box">
            @csrf
            @method('delete')

            <h3 class="text-lg font-bold">Apakah Anda yakin ingin menghapus akun?</h3>
            <p class="py-3 text-sm text-base-content/70">
                Setelah akun dihapus, semua data akan hilang secara permanen. Masukkan password Anda untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="form-control">
                <label for="delete_account_password" class="label">
                    <span class="label-text font-semibold">Password</span>
                </label>
                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password Anda"
                    class="input input-bordered w-full @if($errors->userDeletion->has('password')) input-error @endif"
                />
                @foreach ($errors->userDeletion->get('password') as $message)
                    <p class="text-error text-xs mt-1">{{ $message }}</p>
                @endforeach
            </div>

            <div class="modal-action">
                <button type="button" class="btn" onclick="delete_account_modal.close()">Batal</button>
                <button type="submit" class="btn btn-error">Hapus Akun</button>
            </div>
        </form>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</section>
