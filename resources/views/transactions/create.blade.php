<x-app-layout title="Catat Transaksi">
    <x-page-header
        title="Catat Transaksi"
        subtitle="Tambahkan setoran atau penarikan pada target tabungan Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    @if ($goals->isEmpty())
        <x-empty-state
            icon="target"
            title="Belum ada target tabungan aktif"
            description="Transaksi harus terhubung dengan target tabungan. Buat target terlebih dahulu sebelum mencatat setoran atau penarikan."
        >
            <x-slot name="action">
                <a href="{{ route('savings-goals.create') }}" class="btn btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Buat target tabungan
                </a>
            </x-slot>
        </x-empty-state>
    @else
        @php
            $goalData = $goals->map(fn ($goal) => [
                'id' => $goal->id,
                'name' => $goal->name,
                'balance' => (float) $goal->balance,
                'target' => (float) $goal->target_amount,
            ])->values();

            $categoryData = collect($categories)->map(fn ($label, $key) => ['key' => $key, 'label' => $label])->values();
        @endphp

        <div
            x-data="{
                type: @js(old('type', $type)),
                goalId: @js((string) (old('savings_goal_id', $selectedGoalId) ?? '')),
                goals: @js($goalData),
                categories: @js($categoryData),
                amount: @js(old('amount', '')),
                date: @js(old('transaction_date', date('Y-m-d'))),
                time: @js(old('transaction_time', now()->format('H:i'))),
                method: @js(old('method', 'cash')),
                category: @js(old('category', '')),
                reason: @js(old('reason', '')),
                description: @js(old('description', '')),
                submitting: false,
                confirmOpen: false,
                processing: false,
                processingError: '',
                processingTimer: null,
                inlineError: '',
                goal() { return this.goals.find(goal => String(goal.id) === String(this.goalId)); },
                get balance() { return Number(this.goal()?.balance ?? 0); },
                get target() { return Number(this.goal()?.target ?? 0); },
                get amountValue() { return Math.max(0, Number(this.amount) || 0); },
                get amountDisplay() {
                    const digits = String(this.amount ?? '').replace(/\D/g, '');
                    return digits ? Number(digits).toLocaleString('id-ID') : '';
                },
                onAmountInput(event) {
                    const digits = event.target.value.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
                    this.amount = digits;
                    event.target.value = this.amountDisplay;
                },
                get withdrawal() { return this.type === 'withdrawal'; },
                get afterBalance() { return this.withdrawal ? this.balance - this.amountValue : this.balance + this.amountValue; },
                get insufficient() { return this.withdrawal && this.amountValue > this.balance; },
                get progress() { return this.target > 0 ? Math.min(100, (this.balance / this.target) * 100) : 0; },
                get categoryLabel() {
                    return this.categories.find(item => item.key === this.category)?.label ?? 'Belum dipilih';
                },
                rupiah(value) { return 'Rp ' + Number(value ?? 0).toLocaleString('id-ID'); },
                formatDate(value) {
                    if (!value) return '-';
                    return new Date(value + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                },
                openConfirm() {
                    this.inlineError = '';
                    this.processingError = '';

                    if (!this.goal()) {
                        this.inlineError = 'Pilih target tabungan terlebih dahulu.';
                        return;
                    }

                    if (this.amountValue <= 0) {
                        this.inlineError = 'Nominal transaksi harus lebih dari nol.';
                        return;
                    }

                    if (!this.$refs.form.reportValidity()) {
                        return;
                    }

                    if (this.insufficient) {
                        this.inlineError = 'Nominal penarikan melebihi saldo target yang tersedia.';
                        return;
                    }

                    this.confirmOpen = true;
                },
                confirmSubmit() {
                    if (this.submitting || this.processing) {
                        return;
                    }

                    this.$refs.form.requestSubmit();
                },
                beginProcessing() {
                    if (this.processing) {
                        return;
                    }

                    this.processing = true;
                    this.processingError = '';
                    this.submitting = true;
                    this.confirmOpen = false;

                    if (this.processingTimer) {
                        window.clearTimeout(this.processingTimer);
                    }

                    // Never leave the overlay blocking the app if the request hangs.
                    this.processingTimer = window.setTimeout(() => {
                        this.processing = false;
                        this.submitting = false;
                        this.processingError = 'Proses transaksi memakan waktu terlalu lama. Periksa koneksi Anda, lalu coba lagi.';
                    }, 20000);
                },
                resetProcessing() {
                    if (this.processingTimer) {
                        window.clearTimeout(this.processingTimer);
                        this.processingTimer = null;
                    }

                    this.processing = false;
                    this.submitting = false;
                    this.processingError = '';
                }
            }"
            @pageshow.window="resetProcessing()"
            class="grid gap-6 lg:grid-cols-3"
        >
            <div class="card card-body lg:col-span-2 animate-rise">
                <div class="mb-6">
                    <h2 class="section-title">Detail transaksi</h2>
                    <p class="section-subtitle">Pilih target, jenis transaksi, dan nominal yang ingin dicatat.</p>
                </div>

                <form x-ref="form" method="POST" action="{{ route('transactions.store') }}" class="space-y-6" data-no-progress @submit="beginProcessing()">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', (string) \Illuminate\Support\Str::uuid()) }}">

                    <div>
                        <span class="label">Jenis transaksi <span class="text-rose-500">*</span></span>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border p-4 transition"
                                :class="type === 'deposit' ? 'border-emerald-500 bg-emerald-50/70 ring-2 ring-emerald-500/10' : 'border-slate-200 bg-white hover:border-slate-300'"
                            >
                                <input type="radio" name="type" value="deposit" x-model="type" class="sr-only">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                    <x-icon name="deposit" class="h-5 w-5" />
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-navy-950">Setoran</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Menambah saldo target</span>
                                </span>
                            </label>

                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border p-4 transition"
                                :class="type === 'withdrawal' ? 'border-amber-500 bg-amber-50/70 ring-2 ring-amber-500/10' : 'border-slate-200 bg-white hover:border-slate-300'"
                            >
                                <input type="radio" name="type" value="withdrawal" x-model="type" class="sr-only">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                    <x-icon name="withdraw" class="h-5 w-5" />
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-navy-950">Penarikan</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Mengurangi saldo target</span>
                                </span>
                            </label>
                        </div>
                        @error('type')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="savings_goal_id" class="label">Target tabungan <span class="text-rose-500">*</span></label>
                            <select
                                id="savings_goal_id"
                                name="savings_goal_id"
                                x-model="goalId"
                                class="input @error('savings_goal_id') input-error @enderror"
                                required
                            >
                                <option value="" disabled>Pilih target tabungan</option>
                                @foreach ($goals as $goal)
                                    <option value="{{ $goal->id }}">
                                        {{ $goal->name }} — saldo Rp {{ number_format($goal->balance, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('savings_goal_id')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount" class="label">Nominal <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-medium text-slate-400">Rp</span>
                                <input
                                    id="amount"
                                    type="text"
                                    :value="amountDisplay"
                                    @input="onAmountInput($event)"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="500.000"
                                    class="input pl-10 @error('amount') input-error @enderror"
                                    required
                                >
                                <input type="hidden" name="amount" :value="amount">
                            </div>
                            <p class="mt-1.5 text-xs text-slate-400" x-show="goal()">
                                Saldo tersedia: <span class="font-semibold" :class="insufficient ? 'text-rose-600' : 'text-slate-600'" x-text="rupiah(balance)"></span>
                            </p>
                            @error('amount')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="method" class="label">Metode pencatatan <span class="text-rose-500" x-show="!withdrawal">*</span></label>
                            <select id="method" name="method" x-model="method" class="input" :required="!withdrawal">
                                @foreach ($methods as $key => $label)
                                    <option value="{{ $key }}" @selected(old('method', 'cash') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('method')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="transaction_date" class="label">Tanggal transaksi <span class="text-rose-500">*</span></label>
                            <input
                                id="transaction_date"
                                name="transaction_date"
                                type="date"
                                x-model="date"
                                value="{{ old('transaction_date', date('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}"
                                class="input @error('transaction_date') input-error @enderror"
                                required
                            >
                            @error('transaction_date')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="transaction_time" class="label">Waktu transaksi <span class="text-rose-500">*</span></label>
                            <input
                                id="transaction_time"
                                name="transaction_time"
                                type="time"
                                x-model="time"
                                value="{{ old('transaction_time', now()->format('H:i')) }}"
                                class="input @error('transaction_time') input-error @enderror"
                                required
                            >
                            @error('transaction_time')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2" x-show="withdrawal" x-cloak>
                            <label for="category" class="label">Kategori pengeluaran <span class="text-rose-500">*</span></label>
                            <select
                                id="category"
                                name="category"
                                x-model="category"
                                class="input @error('category') input-error @enderror"
                                :required="withdrawal"
                            >
                                <option value="">Pilih kategori pengeluaran</option>
                                @foreach ($categories as $key => $label)
                                    <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2" x-show="withdrawal" x-cloak>
                            <label for="reason" class="label">Alasan pengeluaran <span class="text-rose-500">*</span></label>
                            <input
                                id="reason"
                                name="reason"
                                type="text"
                                x-model="reason"
                                value="{{ old('reason') }}"
                                list="reason-suggestions"
                                maxlength="200"
                                placeholder="Contoh: Membeli makanan dan minuman"
                                class="input @error('reason') input-error @enderror"
                                :required="withdrawal"
                            >
                            <datalist id="reason-suggestions">
                                @foreach ($reasonSuggestions as $suggestion)
                                    <option value="{{ $suggestion }}"></option>
                                @endforeach
                            </datalist>
                            <p class="mt-1.5 text-xs text-slate-400">Pilih saran yang tersedia atau tulis alasan sendiri.</p>
                            @error('reason')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="label">Catatan tambahan</label>
                            <textarea
                                id="description"
                                name="description"
                                x-model="description"
                                rows="3"
                                maxlength="1000"
                                placeholder="Opsional — contoh: setoran bulanan, kebutuhan darurat..."
                                class="input resize-none @error('description') input-error @enderror"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <p x-show="inlineError" x-cloak class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700" x-text="inlineError"></p>

                    <div x-show="processingError" x-cloak x-transition.opacity class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                        <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                        <div class="flex-1">
                            <p class="font-semibold">Transaksi belum tersimpan.</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-rose-700" x-text="processingError"></p>
                        </div>
                        <button type="button" class="rounded-md p-1 text-rose-600 transition hover:bg-rose-100" @click="processingError = ''" aria-label="Tutup pesan">
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-500">
                        <div class="flex items-start gap-2">
                            <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-teal-600" />
                            <p>Transaksi diproses dalam database transaction. Saldo dihitung dari riwayat transaksi dan penarikan melebihi saldo akan ditolak oleh server.</p>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
                        <button
                            type="button"
                            class="btn"
                            :class="withdrawal ? 'btn-primary' : 'btn-success'"
                            @click="openConfirm()"
                            x-bind:disabled="submitting"
                        >
                            <x-icon name="check" class="h-4 w-4" />
                            <span x-text="withdrawal ? 'Lanjut konfirmasi penarikan' : 'Lanjut konfirmasi setoran'">Lanjut konfirmasi</span>
                        </button>
                    </div>
                </form>
            </div>

            <aside class="space-y-5">
                <div class="card card-body animate-rise stagger-1">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ringkasan target</p>

                    <template x-if="goal()">
                        <div class="mt-3">
                            <h3 class="truncate text-base font-semibold text-navy-950" x-text="goal().name"></h3>

                            <div class="mt-4">
                                <p class="text-xs text-slate-500">Saldo saat ini</p>
                                <p class="mt-1 text-2xl font-semibold text-navy-950" x-text="rupiah(balance)"></p>
                            </div>

                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="progress-fill h-full rounded-full bg-gradient-to-r from-teal-600 to-emerald-500" :style="`width: ${progress}%`"></div>
                            </div>

                            <div class="mt-2 flex justify-between text-xs text-slate-500">
                                <span x-text="`${progress.toFixed(1).replace('.', ',')}%`"></span>
                                <span>Target <span class="font-medium text-slate-700" x-text="rupiah(target)"></span></span>
                            </div>

                            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                                <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Saldo setelah transaksi</p>
                                <p class="mt-1 text-lg font-semibold" :class="insufficient ? 'text-rose-600' : (withdrawal ? 'text-amber-600' : 'text-emerald-600')" x-text="rupiah(afterBalance)"></p>
                                <p class="mt-1 text-[11px]" :class="insufficient ? 'text-rose-600' : 'text-slate-500'" x-text="insufficient ? 'Saldo tidak mencukupi untuk penarikan ini.' : (withdrawal ? 'Saldo akan berkurang setelah dikonfirmasi.' : 'Saldo akan bertambah setelah dikonfirmasi.')"></p>
                            </div>
                        </div>
                    </template>

                    <template x-if="!goal()">
                        <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center">
                            <p class="text-sm text-slate-500">Pilih target tabungan untuk melihat saldo dan progres.</p>
                        </div>
                    </template>
                </div>

                <div class="card card-body animate-rise stagger-2">
                    <div class="flex items-center gap-2 text-slate-700">
                        <x-icon name="info" class="h-4 w-4 text-teal-600" />
                        <h3 class="text-sm font-semibold">Ketentuan transaksi</h3>
                    </div>
                    <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-slate-500">
                        <li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500" /> Nominal harus lebih dari nol.</li>
                        <li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500" /> Penarikan tidak boleh melebihi saldo target.</li>
                        <li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500" /> Tanggal transaksi tidak boleh melewati hari ini.</li>
                        <li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500" /> Riwayat transaksi tersimpan permanen.</li>
                    </ul>
                </div>
            </aside>

            <!-- Confirmation modal -->
            <div
                x-show="confirmOpen"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-[70] flex items-end justify-center overflow-y-auto bg-navy-950/60 p-0 backdrop-blur-sm sm:items-center sm:p-4"
                role="dialog"
                aria-modal="true"
                aria-labelledby="transaction-confirm-title"
                @keydown.escape.window="confirmOpen = false"
            >
                <div class="absolute inset-0" @click="confirmOpen = false"></div>

                <div
                    x-show="confirmOpen"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="transition ease-in duration-180"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-6 sm:translate-y-0 sm:scale-95"
                    class="relative max-h-[92vh] w-full overflow-y-auto rounded-t-3xl bg-white p-5 shadow-card sm:max-w-lg sm:rounded-2xl sm:p-6"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em]" :class="withdrawal ? 'text-amber-600' : 'text-emerald-600'" x-text="withdrawal ? 'Konfirmasi penarikan' : 'Konfirmasi setoran'"></p>
                            <h3 id="transaction-confirm-title" class="mt-1.5 text-lg font-semibold text-navy-950">Periksa rincian transaksi</h3>
                        </div>
                        <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" @click="confirmOpen = false" aria-label="Tutup">
                            <x-icon name="close" class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Target tabungan</p>
                        <p class="mt-0.5 text-sm font-semibold text-navy-950" x-text="goal()?.name ?? '-'"></p>
                        <p class="mt-3 text-3xl font-semibold tracking-tight" :class="withdrawal ? 'text-amber-600' : 'text-emerald-600'" x-text="(withdrawal ? '−' : '+') + rupiah(amountValue)"></p>
                    </div>

                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500">Saldo saat ini</dt>
                            <dd class="font-semibold text-navy-950" x-text="rupiah(balance)"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500">Nominal transaksi</dt>
                            <dd class="font-semibold" :class="withdrawal ? 'text-amber-600' : 'text-emerald-600'" x-text="rupiah(amountValue)"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500">Metode pencatatan</dt>
                            <dd class="font-medium text-slate-700" x-text="method === 'cash' ? 'Tunai' : (method === 'transfer' ? 'Transfer' : 'Lainnya')"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500">Tanggal & waktu</dt>
                            <dd class="text-right font-medium text-slate-700" x-text="formatDate(date) + ', ' + time"></dd>
                        </div>

                        <template x-if="withdrawal">
                            <div class="space-y-2.5 border-t border-slate-100 pt-2.5">
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-slate-500">Kategori</dt>
                                    <dd class="font-medium text-slate-700" x-text="categoryLabel"></dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="text-slate-500">Alasan</dt>
                                    <dd class="max-w-[60%] text-right font-medium text-slate-700" x-text="reason || '-'"></dd>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5" :class="withdrawal ? 'bg-amber-50' : 'bg-emerald-50'">
                            <dt class="font-medium" :class="withdrawal ? 'text-amber-800' : 'text-emerald-800'" x-text="withdrawal ? 'Sisa saldo setelah penarikan' : 'Saldo setelah setoran'"></dt>
                            <dd class="text-base font-bold" :class="withdrawal ? 'text-amber-800' : 'text-emerald-800'" x-text="rupiah(afterBalance)"></dd>
                        </div>
                    </dl>

                    <p x-show="insufficient" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700">
                        Saldo tidak mencukupi. Kurangi nominal penarikan terlebih dahulu.
                    </p>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button type="button" class="btn btn-secondary" @click="confirmOpen = false" x-bind:disabled="submitting">
                            Periksa lagi
                        </button>
                        <button
                            type="button"
                            :class="withdrawal ? 'btn btn-primary' : 'btn btn-success'"
                            @click="confirmSubmit()"
                            x-bind:disabled="submitting || insufficient || amountValue <= 0"
                        >
                            <svg x-show="submitting" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V1.5A10.5 10.5 0 0 0 1.5 12H4Z"></path>
                            </svg>
                            <x-icon x-show="!submitting" name="check" class="h-4 w-4" />
                            <span x-text="submitting ? 'Menyimpan...' : 'Konfirmasi & simpan'">Konfirmasi & simpan</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Processing overlay -->
            <div
                x-show="processing"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-[90] flex items-center justify-center overflow-y-auto bg-navy-950/65 p-4 backdrop-blur-md"
                role="dialog"
                aria-modal="true"
                aria-busy="true"
                aria-labelledby="transaction-processing-title"
            >
                <div class="w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-card sm:p-8">
                    <div class="tx-processing-spinner" aria-hidden="true"></div>

                    <h2 id="transaction-processing-title" class="mt-5 text-lg font-semibold text-navy-950">Sedang memproses transaksi...</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
                        Mohon tunggu, transaksi Anda sedang disimpan ke database. Jangan tutup halaman ini.
                    </p>

                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
                        <div class="tx-processing-bar"></div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
