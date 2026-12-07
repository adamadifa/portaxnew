@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $coaList = $coas->map(function ($c) {
        return [
            'kode_akun' => $c->kode_akun,
            'nama_akun' => $c->nama_akun,
        ];
    })->values()->all();

    $oldItems = old('items');
    if (is_array($oldItems) && count($oldItems) > 0) {
        $initialItems = array_values(array_map(function ($it) {
            return [
                'kode_akun' => (string) ($it['kode_akun'] ?? ''),
                'jumlah' => (int) ($it['jumlah'] ?? 0),
            ];
        }, $oldItems));
    } elseif ($saldoawalbukubesar->details->count() > 0) {
        $initialItems = $saldoawalbukubesar->details->map(function ($d) {
            return [
                'kode_akun' => (string) $d->kode_akun,
                'jumlah' => (int) $d->jumlah,
            ];
        })->values()->all();
    } else {
        $initialItems = [['kode_akun' => '', 'jumlah' => 0]];
    }

    $defaultTanggal = old('tanggal', optional($saldoawalbukubesar->tanggal)->format('Y-m-d') ?? (string) $saldoawalbukubesar->tanggal);
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Edit Saldo Awal Buku Besar</x-slot:title>

    <div x-data="saldoAwalForm()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Accounting</span>
                    <span>/</span>
                    <a href="{{ route('saldoawalbukubesar.index') }}" class="hover:text-slate-600 transition-colors">Saldo Awal Buku Besar</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Edit {{ $saldoawalbukubesar->kode_saldo_awal }}</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                    Edit Saldo Awal Buku Besar ({{ $saldoawalbukubesar->kode_saldo_awal }})
                </h1>
                <p class="text-xs text-slate-500">Perbarui periode, cabang, maupun rincian nominal saldo awal akun.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('saldoawalbukubesar.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-bold transition shadow-2xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        @if($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
                <p class="font-bold mb-1">Periksa kembali data yang diinput:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('saldoawalbukubesar.update', $saldoawalbukubesar->kode_saldo_awal) }}"
              @submit="handleSubmit($event)"
              class="space-y-3.5">
            @csrf
            @method('PUT')

            <!-- HEADER INFORMASI -->
            <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-2xs">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Informasi Periode</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div>
                        <label for="sa_tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                            Tanggal <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                            </div>
                            <input type="text"
                                   id="sa_tanggal"
                                   name="tanggal"
                                   x-model="form.tanggal"
                                   readonly
                                   placeholder="YYYY-MM-DD"
                                   :class="errors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="errors.tanggal">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tanggal"></p>
                        </template>
                    </div>

                    <div>
                        <label for="sa_bulan" class="block text-xs font-bold text-slate-700 mb-1">
                            Bulan <span class="text-rose-500">*</span>
                        </label>
                        <select id="sa_bulan"
                                name="bulan"
                                x-model="form.bulan"
                                :class="errors.bulan ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                            <option value="">Pilih Bulan</option>
                            @foreach($namaBulan as $num => $label)
                                <option value="{{ $num }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <template x-if="errors.bulan">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.bulan"></p>
                        </template>
                    </div>

                    <div>
                        <label for="sa_tahun" class="block text-xs font-bold text-slate-700 mb-1">
                            Tahun <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="sa_tahun"
                               name="tahun"
                               x-model="form.tahun"
                               maxlength="4"
                               inputmode="numeric"
                               placeholder="2026"
                               :class="errors.tahun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                               class="w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                        <template x-if="errors.tahun">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tahun"></p>
                        </template>
                    </div>

                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                        <label for="sa_cabang" class="block text-xs font-bold text-slate-700 mb-1">
                            Cabang
                        </label>
                        <select id="sa_cabang"
                                name="kode_cabang"
                                x-model="form.kode_cabang"
                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua / Pusat</option>
                            @foreach($cabangs as $cabang)
                                <option value="{{ $cabang->kode_cabang }}">
                                    {{ $cabang->kode_cabang }} - {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif
                </div>
            </div>

            <!-- DETAIL AKUN -->
            <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-600">
                            Rincian Saldo Awal Akun <span class="text-rose-500">*</span>
                        </h2>
                        <p class="text-[11px] text-slate-400">Tambahkan atau ubah akun COA beserta nominal saldo awalnya.</p>
                    </div>

                    <button type="button"
                            @click="addRow()"
                            style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                            class="inline-flex items-center justify-center gap-1.5 h-[32px] px-3 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer shrink-0">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Akun</span>
                    </button>
                </div>

                <template x-if="errors.items">
                    <div class="px-4 py-2 bg-rose-50 border-b border-rose-200">
                        <p class="field-error-msg text-[11px] font-semibold text-rose-600" x-text="errors.items"></p>
                    </div>
                </template>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-3.5 py-2.5 w-12 text-center">No</th>
                                <th class="px-3.5 py-2.5">Akun COA <span class="text-rose-500">*</span></th>
                                <th class="px-3.5 py-2.5 w-56 text-right">Jumlah (Rp) <span class="text-rose-500">*</span></th>
                                <th class="px-3.5 py-2.5 w-16 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <template x-for="(item, idx) in items" :key="idx">
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-3.5 py-2 text-center font-mono-num text-slate-400" x-text="idx + 1"></td>
                                    <td class="px-3.5 py-2">
                                        <select :id="'item_akun_' + idx"
                                                :name="'items[' + idx + '][kode_akun]'"
                                                x-model="item.kode_akun"
                                                :class="itemErrors[idx]?.kode_akun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                            <option value="">-- Pilih Akun COA --</option>
                                            <template x-for="coa in coas" :key="coa.kode_akun">
                                                <option :value="coa.kode_akun"
                                                        :selected="item.kode_akun === coa.kode_akun"
                                                        x-text="coa.kode_akun + ' - ' + coa.nama_akun"></option>
                                            </template>
                                        </select>
                                        <template x-if="itemErrors[idx]?.kode_akun">
                                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="itemErrors[idx].kode_akun"></p>
                                        </template>
                                    </td>
                                    <td class="px-3.5 py-2">
                                        <input type="hidden" :name="'items[' + idx + '][jumlah]'" :value="item.jumlah">
                                        <input type="text"
                                               :id="'item_jumlah_' + idx"
                                               inputmode="numeric"
                                               :value="formatRibuan(item.jumlah)"
                                               @input="onJumlahInput(idx, $event)"
                                               placeholder="0"
                                               :class="itemErrors[idx]?.jumlah ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="w-full h-[36px] px-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-900 focus:outline-hidden focus:ring-2">
                                        <template x-if="itemErrors[idx]?.jumlah">
                                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 text-right" x-text="itemErrors[idx].jumlah"></p>
                                        </template>
                                    </td>
                                    <td class="px-3.5 py-2 text-center">
                                        <button type="button"
                                                @click="removeRow(idx)"
                                                :disabled="items.length <= 1"
                                                title="Hapus Baris"
                                                class="w-7 h-7 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 disabled:opacity-40 disabled:cursor-not-allowed inline-flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 border-t border-slate-200 text-xs font-bold text-slate-800">
                                <td colspan="2" class="px-3.5 py-2.5 text-right uppercase tracking-wider text-[11px] text-slate-500">
                                    Total Nominal (<span x-text="items.length"></span> Akun)
                                </td>
                                <td class="px-3.5 py-2.5 text-right font-mono-num text-sm font-black text-slate-900"
                                    x-text="'Rp ' + formatRibuan(totalNominal())"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-slate-200/80 bg-slate-50/50 flex items-center justify-end gap-2">
                    <a href="{{ route('saldoawalbukubesar.index') }}"
                       class="inline-flex items-center justify-center h-[36px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            :disabled="isSubmitting"
                            style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                            class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 disabled:opacity-60 transition cursor-pointer">
                        <span x-show="!isSubmitting">Simpan Perubahan</span>
                        <span x-show="isSubmitting">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function saldoAwalForm() {
            return {
                coas: {!! json_encode($coaList) !!},
                form: {
                    tanggal: {!! json_encode($defaultTanggal) !!},
                    bulan: {!! json_encode((string) old('bulan', (int) $saldoawalbukubesar->bulan)) !!},
                    tahun: {!! json_encode((string) old('tahun', $saldoawalbukubesar->tahun)) !!},
                    kode_cabang: {!! json_encode((string) old('kode_cabang', $saldoawalbukubesar->kode_cabang ?? '')) !!},
                },
                items: {!! json_encode($initialItems) !!},
                errors: {},
                itemErrors: [],
                isSubmitting: false,

                init() {
                    this.$nextTick(() => {
                        if (window.flatpickr) {
                            flatpickr('#sa_tanggal', {
                                dateFormat: 'Y-m-d',
                                allowInput: false,
                                defaultDate: this.form.tanggal,
                                onChange: (selectedDates, dateStr) => {
                                    this.form.tanggal = dateStr;
                                }
                            });
                        }
                    });
                },

                formatRibuan(val) {
                    const num = parseInt(val, 10);
                    if (isNaN(num) || num === 0) return '0';
                    const sign = num < 0 ? '-' : '';
                    return sign + Math.abs(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                },

                onJumlahInput(idx, event) {
                    const raw = String(event.target.value || '');
                    const isNeg = raw.startsWith('-');
                    const digits = raw.replace(/\D/g, '');
                    const num = digits ? parseInt(digits, 10) * (isNeg ? -1 : 1) : 0;
                    this.items[idx].jumlah = num;
                    event.target.value = this.formatRibuan(num);
                },

                addRow() {
                    this.items.push({ kode_akun: '', jumlah: 0 });
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                    });
                },

                removeRow(idx) {
                    if (this.items.length > 1) {
                        this.items.splice(idx, 1);
                        this.itemErrors.splice(idx, 1);
                    }
                },

                totalNominal() {
                    return this.items.reduce((sum, it) => sum + (parseInt(it.jumlah, 10) || 0), 0);
                },

                handleSubmit(event) {
                    this.errors = {};
                    this.itemErrors = [];
                    let firstFocusId = null;

                    if (!String(this.form.tanggal || '').trim()) {
                        this.errors.tanggal = 'Tanggal wajib diisi.';
                        firstFocusId = firstFocusId || 'sa_tanggal';
                    }
                    if (!String(this.form.bulan || '').trim()) {
                        this.errors.bulan = 'Bulan wajib dipilih.';
                        firstFocusId = firstFocusId || 'sa_bulan';
                    }
                    if (!/^\d{4}$/.test(String(this.form.tahun || '').trim())) {
                        this.errors.tahun = 'Tahun harus 4 digit angka.';
                        firstFocusId = firstFocusId || 'sa_tahun';
                    }

                    if (!this.items.length) {
                        this.errors.items = 'Minimal 1 akun harus ditambahkan.';
                    } else {
                        const seen = new Set();
                        this.items.forEach((it, idx) => {
                            const rowErr = {};
                            if (!String(it.kode_akun || '').trim()) {
                                rowErr.kode_akun = 'Akun COA wajib dipilih.';
                                firstFocusId = firstFocusId || ('item_akun_' + idx);
                            } else if (seen.has(it.kode_akun)) {
                                rowErr.kode_akun = 'Akun COA duplikat pada daftar.';
                                firstFocusId = firstFocusId || ('item_akun_' + idx);
                            } else {
                                seen.add(it.kode_akun);
                            }
                            this.itemErrors[idx] = rowErr;
                        });
                    }

                    const hasItemError = this.itemErrors.some(e => e && Object.keys(e).length > 0);
                    if (Object.keys(this.errors).length > 0 || hasItemError) {
                        event.preventDefault();
                        if (firstFocusId) {
                            this.$nextTick(() => document.getElementById(firstFocusId)?.focus());
                        }
                        return;
                    }

                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
