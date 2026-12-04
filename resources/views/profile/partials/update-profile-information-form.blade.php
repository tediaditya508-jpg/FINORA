<section>
    <header>
        <h2 class="text-base font-semibold text-navy-950">Informasi profil</h2>
        <p class="mt-1 text-sm text-slate-500">Perbarui nama, email, dan foto profil akun Anda.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form
        method="post"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data"
        class="mt-6 space-y-5"
        x-data="{
            preview: null,
            removeAvatar: false,
            submitting: false,
            pickAvatar(event) {
                const file = event.target.files?.[0];
                this.preview = file ? URL.createObjectURL(file) : null;
                this.removeAvatar = false;
            }
        }"
        @submit="submitting = true"
    >
        @csrf
        @method('patch')

        <div>
            <span class="label">Foto profil</span>
            <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:flex-row sm:items-center">
                <div class="relative flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-400 text-xl font-bold text-white shadow-sm ring-1 ring-white">
                    <template x-if="preview">
                        <img :src="preview" alt="Pratinjau foto profil" class="h-full w-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <div class="h-full w-full">
                            @if ($user->avatar_url)
                                <img
                                    src="{{ $user->avatar_url }}"
                                    alt="Foto profil saat ini"
                                    class="h-full w-full object-cover"
                                    x-show="!removeAvatar"
                                >
                            @endif
                            <span class="flex h-full w-full items-center justify-center" @if ($user->avatar_url) x-show="removeAvatar" @endif>
                                {{ $user->initials }}
                            </span>
                        </div>
                    </template>
                </div>

                <div class="min-w-0 flex-1">
                    <label for="avatar" class="btn btn-secondary btn-sm cursor-pointer">
                        <x-icon name="camera" class="h-3.5 w-3.5" />
                        Pilih foto
                        <input
                            id="avatar"
                            name="avatar"
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            class="sr-only"
                            @change="pickAvatar($event)"
                        >
                    </label>

                    @if ($user->avatar_url)
                        <label class="ml-1 inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-medium text-rose-600">
                            <input type="checkbox" name="remove_avatar" value="1" x-model="removeAvatar" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            Hapus foto
                        </label>
                    @endif

                    <p class="mt-2 text-xs text-slate-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    <x-input-error class="mt-1.5" :messages="$errors->get('avatar')" />
                </div>
            </div>
        </div>

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                    <p class="text-sm text-amber-800">
                        Email Anda belum terverifikasi.
                        <button form="send-verification" class="font-semibold underline underline-offset-2 hover:text-amber-950">
                            Kirim ulang email verifikasi
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-xs font-medium text-emerald-700">Tautan verifikasi baru telah dikirim ke email Anda.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 border-t border-slate-100 pt-5">
            <x-submit-button label="Simpan perubahan" loading="Menyimpan..." icon="check" />

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="flex items-center gap-1.5 text-sm font-medium text-emerald-600"
                >
                    <x-icon name="check-circle" class="h-4 w-4" />
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
