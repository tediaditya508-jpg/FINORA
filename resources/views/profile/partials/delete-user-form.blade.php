<section class="space-y-5">
    <header>
        <h2 class="text-base font-semibold text-rose-700">Hapus akun</h2>
        <p class="mt-1 text-sm text-slate-500">
            Setelah akun dihapus, seluruh target tabungan dan riwayat transaksi akan dihapus permanen.
            Pastikan Anda telah menyimpan data yang diperlukan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        Hapus akun saya
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            @method('delete')

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-rose-100">
                <x-icon name="alert-circle" class="h-5 w-5" />
            </div>

            <h2 class="mt-4 text-lg font-semibold text-navy-950">Yakin ingin menghapus akun?</h2>

            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Tindakan ini permanen. Seluruh data target tabungan dan transaksi akan ikut terhapus.
                Masukkan password Anda untuk mengonfirmasi.
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="Password" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan password Anda"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-submit-button label="Hapus akun" loading="Menghapus..." icon="trash" class="btn btn-danger" />
            </div>
        </form>
    </x-modal>
</section>
