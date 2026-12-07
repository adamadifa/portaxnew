@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $user = auth()->user();
    $roleName = $user?->roles->first()?->name ?? 'User';
    $branchCode = $user?->kode_cabang ?: 'PST';
@endphp

<x-app-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- WELCOME CARD -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs p-6 sm:p-7"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-white/15 text-[11px] font-bold tracking-wide">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        <span>Selamat Datang di {{ $general_setting->nama_perusahaan ?? 'Portax System' }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        Halo, {{ $user?->name ?? 'Administrator' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-white/80">
                        Role: <strong class="text-white capitalize">{{ $roleName }}</strong>
                        <span class="mx-1.5">•</span>
                        Cabang: <strong class="text-white font-mono-num">{{ $branchCode }}</strong>
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0 bg-white/10 border border-white/15 rounded-xl px-4 py-3">
                    <i data-lucide="calendar" class="w-5 h-5 text-white/85"></i>
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-white/70">Tanggal Hari Ini</span>
                        <span class="text-sm font-black font-mono-num">{{ now()->translatedFormat('d F Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="absolute -right-6 -bottom-8 text-white/[0.10] pointer-events-none">
                <i data-lucide="layers" class="w-40 h-40"></i>
            </div>
        </div>

    </div>
</x-app-layout>
