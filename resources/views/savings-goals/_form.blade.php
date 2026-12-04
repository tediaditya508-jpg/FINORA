@php
    $isEdit = isset($goal) && $goal !== null;
    $hasImage = $isEdit && $goal->image_url;
@endphp

<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    class="space-y-6"
    x-data="{
        submitting: false,
        icon: @js(old('icon', $goal->icon ?? 'target')),
        startDate: @js(old('start_date', isset($goal->start_date) && $goal->start_date ? $goal->start_date->format('Y-m-d') : date('Y-m-d'))),
        preview: null,
        removeImage: false,
        pickImage(event) {
            const file = event.target.files?.[0];
            this.preview = file ? URL.createObjectURL(file) : null;
        }
    }"
    @submit="submitting = true"
>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="name" class="label">Nama target <span class="text-rose-500">*</span></label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $goal->name ?? '') }}"
                placeholder="Contoh: Beli laptop, Dana pendidikan, Liburan"
                class="input @error('name') input-error @enderror"
                maxlength="100"
                required
                autofocus
            >
            @error('name')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="target_amount" class="label">Nominal target <span class="text-rose-500">*</span></label>
            <div x-data="rupiahField(@js(old('target_amount', $goal->target_amount ?? '')))">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-slate-400">Rp</span>
                    <input
                        id="target_amount"
                        type="text"
                        x-model="display"
                        @input="onInput($event)"
                        inputmode="numeric"
                        autocomplete="off"
                        placeholder="5.000.000"
                        class="input pl-10 @error('target_amount') input-error @enderror"
                        required
                    >
                    <input type="hidden" name="target_amount" :value="raw">
                </div>
                <p class="mt-1.5 text-xs text-slate-400">Nominal akan diformat otomatis mengikuti Rupiah.</p>
            </div>
            @error('target_amount')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="priority" class="label">Prioritas target</label>
            <select id="priority" name="priority" class="input @error('priority') input-error @enderror">
                <option value="high" @selected(old('priority', $goal->priority ?? 'medium') === 'high')>Tinggi — butuh perhatian utama</option>
                <option value="medium" @selected(old('priority', $goal->priority ?? 'medium') === 'medium')>Sedang — rencana rutin</option>
                <option value="low" @selected(old('priority', $goal->priority ?? 'medium') === 'low')>Rendah — fleksibel</option>
            </select>
            @error('priority')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="start_date" class="label">Tanggal mulai menabung</label>
            <input
                id="start_date"
                name="start_date"
                type="date"
                x-model="startDate"
                value="{{ old('start_date', isset($goal->start_date) && $goal->start_date ? $goal->start_date->format('Y-m-d') : date('Y-m-d')) }}"
                class="input @error('start_date') input-error @enderror"
            >
            <p class="mt-1.5 text-xs text-slate-400">Gunakan tanggal mulai agar perkiraan waktu lebih akurat.</p>
            @error('start_date')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="target_date" class="label">Target tanggal tercapai</label>
            <input
                id="target_date"
                name="target_date"
                type="date"
                :min="startDate || null"
                value="{{ old('target_date', isset($goal->target_date) && $goal->target_date ? $goal->target_date->format('Y-m-d') : '') }}"
                class="input @error('target_date') input-error @enderror"
            >
            <p class="mt-1.5 text-xs text-slate-400">Opsional. Tidak boleh lebih awal dari tanggal mulai.</p>
            @error('target_date')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <span class="label">Ikon target</span>
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-6">
                @foreach ($icons as $key => $label)
                    <label
                        class="group flex cursor-pointer flex-col items-center gap-1.5 rounded-xl border p-2.5 text-center transition"
                        :class="icon === '{{ $key }}' ? 'border-teal-500 bg-teal-50/70 text-teal-700 ring-2 ring-teal-500/10' : 'border-slate-200 bg-white text-slate-500 hover:border-slate-300 hover:bg-slate-50'"
                        title="{{ $label }}"
                    >
                        <input type="radio" name="icon" value="{{ $key }}" x-model="icon" class="sr-only">
                        <x-icon :name="$key" class="h-5 w-5" />
                        <span class="truncate text-[10px] font-medium">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('icon')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="image" class="label">Foto target <span class="font-normal text-slate-400">(opsional)</span></label>

            @if ($hasImage)
                <div class="mb-3 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3" x-show="!removeImage">
                    <img :src="preview || @js($goal->image_url)" alt="Foto target saat ini" class="h-16 w-16 rounded-lg object-cover ring-1 ring-slate-200">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-medium text-slate-700">Foto saat ini</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">Pilih berkas baru untuk mengganti foto.</p>
                    </div>
                    <label class="flex cursor-pointer items-center gap-1.5 text-[11px] font-medium text-rose-600">
                        <input type="checkbox" name="remove_image" value="1" x-model="removeImage" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        Hapus
                    </label>
                </div>
            @endif

            <input
                id="image"
                name="image"
                type="file"
                accept="image/png,image/jpeg,image/webp"
                class="input file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-teal-700 @error('image') input-error @enderror"
                @change="pickImage($event)"
            >
            <p class="mt-1.5 text-xs text-slate-400">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

            <div class="mt-3" x-show="preview" x-cloak>
                <img :src="preview" alt="Pratinjau foto target" class="h-24 w-24 rounded-xl object-cover ring-1 ring-slate-200">
            </div>

            @error('image')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="label">Deskripsi target</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                maxlength="1000"
                placeholder="Ceritakan alasan atau rencana Anda untuk target ini..."
                class="input resize-none @error('description') input-error @enderror"
            >{{ old('description', $goal->description ?? '') }}</textarea>
            @error('description')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
        <a href="{{ $isEdit ? route('savings-goals.show', $goal) : route('savings-goals.index') }}" class="btn btn-secondary">
            Batal
        </a>
        <x-submit-button :label="$submitLabel" loading="Menyimpan..." />
    </div>
</form>
