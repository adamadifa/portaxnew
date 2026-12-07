@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $totalDpp = (int) $pembelianmarketing->details->sum('subtotal');
    $totalPpn = $totalDpp * (11 / 12) * 0.12;
    $totalPembelian = (int) round($totalDpp + $totalPpn);
    $totalBayar = (int) $pembelianmarketing->historiBayar->sum('jumlah');
    $sisaHutang = max(0, $totalPembelian - $totalBayar);
    $jenisBayarMap = [
        'TN' => 'Cash / Tunai',
        'TR' => 'Transfer',
        'KR' => 'Kredit',
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Detail Pembelian Marketing - {{ $pembelianmarketing->no_bukti }}</x-slot:title>

    <div x-data="pembelianShow({{ $sisaHutang }})"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Marketing</span>
                    <span>/</span>
                    <a href="{{ route('pembelianmarketing.index') }}" class="hover:text-slate-600 transition-colors">Pembelian Marketing</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">{{ $pembelianmarketing->no_bukti }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Detail Pembelian {{ $pembelianmarketing->no_bukti }}</h1>
                    @if ($sisaHutang === 0 && $totalPembelian > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">LUNAS</span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">BELUM LUNAS</span>
                    @endif
                </div>
                <p class="text-xs text-slate-500">Informasi supplier, detail item pembelian, dan histori pembayaran hutang supplier.</p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('pembelianmarketing.edit', $pembelianmarketing->no_bukti) }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-xs transition whitespace-nowrap">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    <span>Edit</span>
                </a>
                <a href="{{ route('pembelianmarketing.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-bold shadow-2xs transition whitespace-nowrap">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <!-- 2. SUMMARY STRIP -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Pembelian</span>
                    <span class="text-lg sm:text-xl font-black font-mono-num block mt-0.5">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Bayar</span>
                    <span class="text-lg sm:text-xl font-black font-mono-num block mt-0.5">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Sisa Hutang</span>
                    <span class="text-lg sm:text-xl font-black font-mono-num block mt-0.5">Rp {{ number_format($sisaHutang, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Transaksi</span>
                    <span class="text-lg sm:text-xl font-black block mt-0.5">
                        {{ $pembelianmarketing->jenis_transaksi === 'T' ? 'TUNAI' : 'KREDIT' }} ({{ $pembelianmarketing->jenis_bayar }})
                    </span>
                </div>
            </div>
        </div>

        <!-- 3. INFO SUPPLIER & PEMBELIAN -->
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-4">
            <dl class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-xs">
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">No. Bukti</dt>
                    <dd class="font-bold font-mono-num text-slate-900 mt-0.5">{{ $pembelianmarketing->no_bukti }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Tanggal</dt>
                    <dd class="font-bold font-mono-num text-slate-800 mt-0.5">{{ $pembelianmarketing->tanggal }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Supplier</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">{{ $pembelianmarketing->supplier->nama_supplier ?? $pembelianmarketing->kode_supplier }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Cabang</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $pembelianmarketing->cabang->nama_cabang ?? ($pembelianmarketing->kode_cabang ?: 'Pusat') }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Jumlah Item</dt>
                    <dd class="font-bold font-mono-num text-slate-800 mt-0.5">{{ $pembelianmarketing->details->count() }} Item</dd>
                </div>
            </dl>
        </div>

        <!-- 4 & 5. DETAIL PRODUK & HISTORI PEMBAYARAN (SIDE BY SIDE) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
            <!-- 4. DETAIL PRODUK -->
            <div class="lg:col-span-7 rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="7" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="package" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Detail Produk Pembelian</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">{{ $pembelianmarketing->details->count() }} Item</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode Produk</th>
                            <th class="py-2 px-3 min-w-[200px]">Nama Produk</th>
                            <th class="py-2 px-3 text-center">Qty (Dus)</th>
                            <th class="py-2 px-3 text-right">Harga / Dus</th>
                            <th class="py-2 px-3 text-right">PPN</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($pembelianmarketing->details as $d)
                            @php
                                $isiDus = max(1, (int) ($d->produk->isi_pcs_dus ?? 1));
                                $qtyDus = intdiv((int) $d->jumlah, $isiDus);
                                $dDpp = (int) $d->subtotal;
                                $dPpn = $dDpp * (11 / 12) * 0.12;
                                $dJumlah = $dDpp + $dPpn;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700">{{ $d->kode_produk }}</td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $d->produk->nama_produk ?? $d->kode_produk }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ number_format($qtyDus, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_dus, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format(round($dPpn), 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format(round($dJumlah), 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 text-xs">Tidak ada item produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                        <tr>
                            <td colspan="5" class="py-2.5 px-3 text-right font-bold uppercase text-slate-600">Total</td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-bold text-slate-700">{{ number_format(round($totalPpn), 0, ',', '.') }}</td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-black text-slate-900">{{ number_format($totalPembelian, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- 5. HISTORI PEMBAYARAN -->
        <div class="lg:col-span-5 rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="px-3.5 py-2.5 flex items-center justify-between border-b border-slate-200/80 bg-slate-50/70">
                <div class="flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Histori Pembayaran</h2>
                </div>
                <button type="button"
                        @click="openBayarModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center gap-1.5 h-[32px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Input Pembayaran</span>
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/95" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No. Bukti</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Jenis Bayar</th>
                            <th class="py-2 px-3 text-right">Jumlah</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($pembelianmarketing->historiBayar->sortByDesc('tanggal') as $hb)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num font-bold text-slate-800">{{ $hb->no_bukti }}</td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $hb->tanggal }}</td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">{{ $jenisBayarMap[$hb->jenis_bayar] ?? $hb->jenis_bayar }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-700">Rp {{ number_format((int) $hb->jumlah, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    <form method="POST"
                                          action="{{ route('pembelianmarketing.pembayaran.destroy', $hb->no_bukti) }}"
                                          class="inline-flex m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDeleteBayarPembelian(this.closest('form'), @js($hb->no_bukti))"
                                                title="Hapus Pembayaran"
                                                class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400 text-xs">Belum ada histori pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                        <tr>
                            <td colspan="3" class="py-2 px-3 text-right font-bold uppercase text-slate-600">Total Pembayaran</td>
                            <td class="py-2 px-3 text-right font-mono-num font-black text-emerald-700">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        </div>

        <!-- MODAL INPUT PEMBAYARAN -->
        <div x-show="bayarOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
                     class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="wallet" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Input Pembayaran Pembelian</h3>
                        </div>
                        <button type="button" @click="bayarOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <form method="POST"
                          action="{{ route('pembelianmarketing.pembayaran.store', $pembelianmarketing->no_bukti) }}"
                          @submit="handleBayarSubmit($event)"
                          novalidate
                          class="p-5 space-y-3">
                        @csrf

                        <div class="rounded-lg bg-blue-50 border border-blue-200/80 px-3.5 py-2.5 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-blue-700">
                                <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Sisa Bayar</span>
                            </div>
                            <span class="text-sm font-black font-mono-num text-blue-800">Rp {{ number_format($sisaHutang, 0, ',', '.') }}</span>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="bayar_tanggal"
                                       name="tanggal"
                                       x-model="bayar.tanggal"
                                       placeholder="Tanggal Pembayaran *"
                                       readonly
                                       :class="bayarErrors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                            </div>
                            <template x-if="bayarErrors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="bayarErrors.tanggal"></p>
                            </template>
                        </div>

                        <div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-slate-400">Rp</span>
                                <input type="text"
                                       inputmode="numeric"
                                       id="bayar_jumlah"
                                       :value="bayar.jumlahDisplay"
                                       @input="onBayarJumlahInput($event)"
                                       placeholder="Jumlah Bayar *"
                                       :class="bayarErrors.jumlah ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <input type="hidden" name="jumlah" :value="bayar.jumlah">
                            </div>
                            <template x-if="bayarErrors.jumlah">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="bayarErrors.jumlah"></p>
                            </template>
                        </div>

                        <div>
                            <select id="bayar_jenis"
                                    name="jenis_bayar"
                                    x-model="bayar.jenis_bayar"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="TN">CASH / TUNAI (TN)</option>
                                <option value="TR">TRANSFER (TR)</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="bayarOpen = false" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 cursor-pointer">
                                <span x-show="!isSubmitting">Simpan Pembayaran</span>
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

        function confirmDeleteBayarPembelian(form, noBukti) {
            Swal.fire({
                title: 'Hapus Pembayaran?',
                text: `Bukti pembayaran ${noBukti} akan dihapus permanen.`,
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

        function pembelianShow(sisaHutang) {
            return {
                bayarOpen: false,
                isBouncing: false,
                isSubmitting: false,
                bayar: {
                    tanggal: '{{ now()->toDateString() }}',
                    jumlah: sisaHutang > 0 ? sisaHutang : 0,
                    jumlahDisplay: sisaHutang > 0 ? new Intl.NumberFormat('id-ID').format(sisaHutang) : '',
                    jenis_bayar: 'TN',
                },
                bayarErrors: {},

                onBayarJumlahInput(e) {
                    const raw = String(e.target.value || '').replace(/\D/g, '');
                    const num = raw ? parseInt(raw, 10) : 0;
                    this.bayar.jumlah = num;
                    this.bayar.jumlahDisplay = num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '';
                    e.target.value = this.bayar.jumlahDisplay;
                    if (num > sisaHutang) {
                        this.bayarErrors.jumlah = 'Jumlah bayar tidak boleh melebihi sisa bayar (Rp ' + new Intl.NumberFormat('id-ID').format(sisaHutang) + ').';
                    } else {
                        delete this.bayarErrors.jumlah;
                    }
                },

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                openBayarModal() {
                    this.isSubmitting = false;
                    this.bayarErrors = {};
                    this.bayarOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('bayar_jumlah')?.focus();
                    });
                },

                handleBayarSubmit(event) {
                    this.bayarErrors = {};
                    if (!this.bayar.tanggal) this.bayarErrors.tanggal = 'Tanggal pembayaran wajib diisi.';
                    if (!this.bayar.jumlah || Number(this.bayar.jumlah) < 1) {
                        this.bayarErrors.jumlah = 'Jumlah pembayaran minimal 1.';
                    } else if (Number(this.bayar.jumlah) > sisaHutang) {
                        this.bayarErrors.jumlah = 'Jumlah bayar tidak boleh melebihi sisa bayar (Rp ' + new Intl.NumberFormat('id-ID').format(sisaHutang) + ').';
                    }

                    if (Object.keys(this.bayarErrors).length > 0) {
                        event.preventDefault();
                        const first = Object.keys(this.bayarErrors)[0];
                        const map = { tanggal: 'bayar_tanggal', jumlah: 'bayar_jumlah' };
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
