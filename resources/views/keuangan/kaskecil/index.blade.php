@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Kas Kecil</x-slot:title>

    <div x-data="kasKecilManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Keuangan</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Kas Kecil</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Kas Kecil</h1>
                <p class="text-xs text-slate-500">Kelola transaksi penerimaan (Debet) dan pengeluaran (Kredit) kas kecil cabang.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Kas Kecil</span>
                </button>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('kaskecil.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari no bukti, akun, atau keterangan..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Cabang</option>
                            @foreach ($cabangs as $c)
                                <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') === $c->kode_cabang ? 'selected' : '' }}>
                                    {{ $c->kode_cabang }} - {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
@endif

                    <div class="lg:col-span-2 relative">
                        <select name="debet_kredit"
                                class="w-full h-[34px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua D/K</option>
                            <option value="D" {{ request('debet_kredit') === 'D' ? 'selected' : '' }}>Debet (Masuk)</option>
                            <option value="K" {{ request('debet_kredit') === 'K' ? 'selected' : '' }}>Kredit (Keluar)</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="dari"
                               value="{{ request('dari') }}"
                               placeholder="Dari Tanggal"
                               readonly
                               class="flatpickr-date w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="lg:col-span-1 relative">
                        <input type="text"
                               name="sampai"
                               value="{{ request('sampai') }}"
                               placeholder="Sampai"
                               readonly
                               class="flatpickr-date w-full h-[34px] px-2.5 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('debet_kredit') || request('dari') || request('sampai'))
                            <a href="{{ route('kaskecil.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- 3. DATA TABLE -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="9" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="wallet" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Transaksi Kas Kecil</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $kaskecil->total() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">No. Bukti</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3">Akun</th>
                            <th class="py-2 px-3 min-w-[200px]">Keterangan</th>
                            <th class="py-2 px-3 text-center">D/K</th>
                            <th class="py-2 px-3 text-right">Jumlah</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($kaskecil as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($kaskecil->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->no_bukti }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $d->tanggal }}</td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">{{ $d->kode_cabang }}</td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $d->kode_akun }} {{ $d->coa ? '- '.$d->coa->nama_akun : '' }}</td>
                                <td class="py-1.5 px-3 text-slate-800">{{ $d->keterangan ?: '-' }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->debet_kredit === 'D')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Debet</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Kredit</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">
                                    Rp {{ number_format((int) $d->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'id' => $d->id,
                                                    'no_bukti' => $d->no_bukti,
                                                    'tanggal' => $d->tanggal,
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'kode_akun' => $d->kode_akun,
                                                    'debet_kredit' => $d->debet_kredit,
                                                    'jumlah' => (int) $d->jumlah,
                                                    'kode_peruntukan' => $d->kode_peruntukan ?? '',
                                                    'keterangan' => $d->keterangan ?? '',
                                                ]) }})"
                                                title="Edit Kas Kecil"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('kaskecil.destroy', $d->id) }}"
                                              class="inline-flex m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteKasKecil(this.closest('form'), @js($d->no_bukti))"
                                                    title="Hapus Kas Kecil"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="wallet" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data kas kecil ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Klik "Tambah Kas Kecil" untuk mencatat transaksi baru.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($kaskecil->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $kaskecil->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 4. MODAL CREATE / EDIT -->
        <div x-show="isModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
                     class="relative w-full max-w-lg rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="wallet" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900" x-text="mode === 'create' ? 'Tambah Kas Kecil' : 'Edit Kas Kecil'"></h3>
                        </div>
                        <button type="button" @click="closeModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form method="POST"
                          :action="mode === 'create' ? '{{ route('kaskecil.store') }}' : `{{ url('kaskecil') }}/${form.id}`"
                          @submit="handleSubmit($event)"
                          novalidate
                          class="p-5 space-y-3">
                        @csrf
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="kk_no_bukti" class="block text-xs font-bold text-slate-700 mb-1">
                                    No. Bukti <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       id="kk_no_bukti"
                                       name="no_bukti"
                                       x-model="form.no_bukti"
                                       maxlength="12"
                                       placeholder="No. Bukti"
                                       :class="errors.no_bukti ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] px-3 text-xs font-semibold font-mono-num uppercase rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <template x-if="errors.no_bukti">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.no_bukti"></p>
                                </template>
                            </div>

                            <div>
                                <label for="kk_tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                                    Tanggal <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           id="kk_tanggal"
                                           name="tanggal"
                                           x-model="form.tanggal"
                                           placeholder="Pilih Tanggal"
                                           readonly
                                           :class="errors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                </div>
                                <template x-if="errors.tanggal">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tanggal"></p>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                                <label for="kk_cabang" class="block text-xs font-bold text-slate-700 mb-1">
                                    Cabang <span class="text-rose-500">*</span>
                                </label>
                                <select id="kk_cabang"
                                        name="kode_cabang"
                                        x-model="form.kode_cabang"
                                        :class="errors.kode_cabang ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                    <option value="">-- Pilih Cabang --</option>
                                    @foreach ($cabangs as $c)
                                        <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                                    @endforeach
                                </select>
                                <template x-if="errors.kode_cabang">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.kode_cabang"></p>
                                </template>
                            </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif

                            <div>
                                <label for="kk_akun" class="block text-xs font-bold text-slate-700 mb-1">
                                    Kode Akun <span class="text-rose-500">*</span>
                                </label>
                                <select id="kk_akun"
                                        name="kode_akun"
                                        x-model="form.kode_akun"
                                        :class="errors.kode_akun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                    <option value="">-- Pilih Akun COA --</option>
                                    @foreach ($coas as $coa)
                                        <option value="{{ $coa->kode_akun }}">{{ $coa->kode_akun }} - {{ $coa->nama_akun }}</option>
                                    @endforeach
                                </select>
                                <template x-if="errors.kode_akun">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.kode_akun"></p>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="kk_dk" class="block text-xs font-bold text-slate-700 mb-1">
                                    Debet / Kredit <span class="text-rose-500">*</span>
                                </label>
                                <select id="kk_dk"
                                        name="debet_kredit"
                                        x-model="form.debet_kredit"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                    <option value="K">Kredit (Pengeluaran)</option>
                                    <option value="D">Debet (Penerimaan)</option>
                                </select>
                            </div>

                            <div>
                                <label for="kk_jumlah" class="block text-xs font-bold text-slate-700 mb-1">
                                    Jumlah <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-slate-400">Rp</span>
                                    <input type="text"
                                           inputmode="numeric"
                                           id="kk_jumlah"
                                           :value="form.jumlahDisplay"
                                           @input="onJumlahInput($event)"
                                           placeholder="0"
                                           :class="errors.jumlah ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                           class="w-full h-[36px] pl-9 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                    <input type="hidden" name="jumlah" :value="form.jumlah">
                                </div>
                                <template x-if="errors.jumlah">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.jumlah"></p>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label for="kk_keterangan" class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                            <textarea id="kk_keterangan"
                                      name="keterangan"
                                      rows="2"
                                      x-model="form.keterangan"
                                      placeholder="Keterangan transaksi (opsional)"
                                      class="w-full px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="closeModal()" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 cursor-pointer">
                                <span x-show="!isSubmitting">Simpan</span>
                                <span x-show="isSubmitting">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.flatpickr) {
                flatpickr('.flatpickr-date', { dateFormat: 'Y-m-d', allowInput: false });
            }
        });

        function confirmDeleteKasKecil(form, noBukti) {
            Swal.fire({
                title: 'Hapus Kas Kecil?',
                text: `Transaksi kas kecil ${noBukti} akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'v2-delete-modal rounded-xl',
                    confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                    cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 transition shadow-2xs cursor-pointer mr-2'
                }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        }

        function kasKecilManagement() {
            return {
                isModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                form: {
                    id: null,
                    no_bukti: '',
                    tanggal: '{{ now()->toDateString() }}',
                    kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                    kode_akun: '1-1102',
                    debet_kredit: 'K',
                    jumlah: 0,
                    jumlahDisplay: '',
                    keterangan: '',
                },
                errors: {},

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                onJumlahInput(e) {
                    const raw = String(e.target.value || '').replace(/\D/g, '');
                    const num = raw ? parseInt(raw, 10) : 0;
                    this.form.jumlah = num;
                    this.form.jumlahDisplay = num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '';
                    e.target.value = this.form.jumlahDisplay;
                },

                openCreateModal() {
                    this.mode = 'create';
                    this.isSubmitting = false;
                    this.errors = {};
                    this.form = {
                        id: null,
                        no_bukti: '',
                        tanggal: '{{ now()->toDateString() }}',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        kode_akun: '1-1102',
                        debet_kredit: 'K',
                        jumlah: 0,
                        jumlahDisplay: '',
                        keterangan: '',
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => document.getElementById('kk_no_bukti')?.focus());
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.isSubmitting = false;
                    this.errors = {};
                    const num = Number(item.jumlah) || 0;
                    this.form = {
                        id: item.id,
                        no_bukti: item.no_bukti,
                        tanggal: item.tanggal,
                        kode_cabang: item.kode_cabang,
                        kode_akun: item.kode_akun,
                        debet_kredit: item.debet_kredit,
                        jumlah: num,
                        jumlahDisplay: num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '',
                        keterangan: item.keterangan || '',
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => document.getElementById('kk_no_bukti')?.focus());
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                handleSubmit(event) {
                    this.errors = {};
                    if (!String(this.form.no_bukti || '').trim()) this.errors.no_bukti = 'No. bukti wajib diisi.';
                    if (!this.form.tanggal) this.errors.tanggal = 'Tanggal wajib diisi.';
                    if (!this.form.kode_cabang) this.errors.kode_cabang = 'Silahkan pilih cabang.';
                    if (!String(this.form.kode_akun || '').trim()) this.errors.kode_akun = 'Kode akun wajib diisi.';
                    if (!this.form.jumlah || Number(this.form.jumlah) < 1) this.errors.jumlah = 'Jumlah minimal 1.';

                    if (Object.keys(this.errors).length > 0) {
                        event.preventDefault();
                        const first = Object.keys(this.errors)[0];
                        const map = { no_bukti: 'kk_no_bukti', tanggal: 'kk_tanggal', kode_cabang: 'kk_cabang', kode_akun: 'kk_akun', jumlah: 'kk_jumlah' };
                        this.$nextTick(() => document.getElementById(map[first])?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
