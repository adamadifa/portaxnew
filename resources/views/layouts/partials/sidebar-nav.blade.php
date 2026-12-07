<div class="flex items-center justify-between mb-3 shrink-0">
    <!-- Logo Icon & Brand Text -->
    <div class="flex items-center gap-2.5 min-w-0" :class="{ 'lg:w-full lg:justify-center': sidebarCollapsed }">
        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-500/30 shrink-0 aspect-square">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
        </div>
        <span x-show="!sidebarCollapsed" class="text-xl font-black tracking-tight text-slate-900 whitespace-nowrap transition-opacity duration-200">
            Portax<span class="text-blue-600 font-bold text-xs align-super ml-0.5">™</span>
        </span>
    </div>
    
    <!-- Desktop Collapse Button -->
    <button @click="sidebarCollapsed = !sidebarCollapsed" 
            title="Toggle Sidebar"
            class="hidden lg:flex text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors shrink-0"
            :class="{ 'lg:hidden': sidebarCollapsed }">
        <svg class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
        </svg>
    </button>

    <!-- Mobile Close Button -->
    <button @click="mobileSidebarOpen = false" 
            class="lg:hidden text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

<!-- Desktop Mini Toggle Button when Collapsed -->
<div x-show="sidebarCollapsed" class="hidden lg:flex justify-center mb-3 shrink-0">
    <button @click="sidebarCollapsed = false" 
            title="Expand Sidebar"
            class="text-slate-400 hover:text-blue-600 p-1.5 rounded-lg hover:bg-blue-50 transition-colors">
        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
        </svg>
    </button>
</div>

<!-- Main Navigation Groups (Scrollable Middle Area) -->
<nav id="sidebar-nav-scroll"
     x-init="
         const savedPos = sessionStorage.getItem('sidebar_scroll_pos');
         if (savedPos !== null) {
             $el.scrollTop = parseInt(savedPos, 10);
         }
     "
     @scroll.passive="sessionStorage.setItem('sidebar_scroll_pos', $el.scrollTop)"
     class="flex-1 min-h-0 overflow-y-auto space-y-2.5 pr-1">
    <!-- Dashboard -->
    <div>
        <a href="{{ route('dashboard') }}" 
           :title="sidebarCollapsed ? 'Dashboard' : ''"
           class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-bold shadow-xs' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-all"
           :class="{ 'justify-center px-0': sidebarCollapsed }">
            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 4h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1" />
                <path d="M5 16h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-2a1 1 0 0 1 1 -1" />
                <path d="M15 12h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1" />
                <path d="M15 4h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-2a1 1 0 0 1 1 -1" />
            </svg>
            <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Dashboard</span>
        </a>
    </div>

    <!-- 1. DATA MASTER -->
    @canany(['cabang.index', 'salesman.index', 'harga.index', 'pelanggan.index', 'suppliermarketing.index'])
    <div>
        <div class="px-2.5 mb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider" x-show="!sidebarCollapsed">
            Data Master
        </div>
        <div class="my-1.5 border-t border-slate-100" x-show="sidebarCollapsed"></div>
        <div class="space-y-0">
            @can('cabang.index')
            <a href="{{ route('cabang.index') }}" :title="sidebarCollapsed ? 'Cabang' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('cabang.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('cabang.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 21l18 0" />
                    <path d="M5 21v-14l8 -4v18" />
                    <path d="M19 21v-10l-6 -4" />
                    <path d="M9 9l0 .01" />
                    <path d="M9 12l0 .01" />
                    <path d="M9 15l0 .01" />
                    <path d="M9 18l0 .01" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Cabang</span>
            </a>
            @endcan
            @can('salesman.index')
            <a href="{{ route('salesman.index') }}" :title="sidebarCollapsed ? 'Salesman' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('salesman.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('salesman.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 3.2a9 9 0 0 0 -5 13.8" />
                    <path d="M14 20.8a9 9 0 0 0 5 -13.8" />
                    <path d="M12 7a3 3 0 1 0 0 6a3 3 0 0 0 0 -6z" />
                    <path d="M6.5 17.5a6 6 0 0 1 11 0" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Salesman</span>
            </a>
            @endcan
            @can('harga.index')
            <a href="{{ route('harga.index') }}" :title="sidebarCollapsed ? 'Harga' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('harga.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('harga.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                    <path d="M3 6v5.172a2 2 0 0 0 .586 1.414l7.71 7.71a2.41 2.41 0 0 0 3.408 0l5.592 -5.592a2.41 2.41 0 0 0 0 -3.408l-7.71 -7.71a2 2 0 0 0 -1.414 -.586h-5.172a3 3 0 0 0 -3 3z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Harga</span>
            </a>
            <a href="{{ route('hargasupplier.index') }}" :title="sidebarCollapsed ? 'Harga Supplier' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('hargasupplier.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('hargasupplier.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7.859 6h-2.834a2.025 2.025 0 0 0 -2.025 2.025v2.834c0 .537 .213 1.052 .593 1.432l6.116 6.116a2.025 2.025 0 0 0 2.864 0l2.834 -2.834a2.025 2.025 0 0 0 0 -2.864l-6.117 -6.116a2.025 2.025 0 0 0 -1.431 -.593z" />
                    <path d="M17.573 18.407l2.834 -2.834a2.025 2.025 0 0 0 0 -2.864l-7.117 -7.116" />
                    <path d="M6 9h-.01" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Harga Supplier</span>
            </a>
            @endcan
            @can('pelanggan.index')
            <a href="{{ route('pelanggan.index') }}" :title="sidebarCollapsed ? 'Pelanggan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('pelanggan.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('pelanggan.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Pelanggan</span>
            </a>
            @endcan
            @can('suppliermarketing.index')
            <a href="{{ route('supplier.index') }}" :title="sidebarCollapsed ? 'Supplier Marketing' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('supplier.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('supplier.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 21l18 0" />
                    <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4" />
                    <path d="M5 21l0 -10.15" />
                    <path d="M19 21l0 -10.15" />
                    <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Supplier Marketing</span>
            </a>
            @endcan
        </div>
    </div>
    @endcanany

    <!-- 2. GUDANG -->
    @canany(['sagudangcabang.index', 'suratjalancbg.index', 'reject.index', 'repackcbg.index', 'gantibarangcbg.index', 'gc.goodstok'])
    <div>
        <div class="px-2.5 mb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider" x-show="!sidebarCollapsed">
            Gudang
        </div>
        <div class="my-1.5 border-t border-slate-100" x-show="sidebarCollapsed"></div>
        <div class="space-y-0">
            @can('sagudangcabang.index')
            <a href="{{ route('sagudangcabang.index') }}" :title="sidebarCollapsed ? 'Saldo Awal' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('sagudangcabang.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('sagudangcabang.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 14l2 2l4 -4" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Saldo Awal</span>
            </a>
            @endcan
            @can('suratjalancbg.index')
            <a href="{{ route('suratjalancbg.index') }}" :title="sidebarCollapsed ? 'Surat Jalan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('suratjalancbg.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('suratjalancbg.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Surat Jalan</span>
            </a>
            @endcan
            @can('reject.index')
            <a href="{{ route('reject.index') }}" :title="sidebarCollapsed ? 'Reject' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('reject.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('reject.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M8.812 4.793l3.188 -1.793l8 4.5v8.5m-2.282 1.699l-5.718 3.208l-8 -4.5v-9l2.223 -1.25" />
                    <path d="M14.543 10.57l5.457 -3.07" />
                    <path d="M3 3l18 18" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Reject</span>
            </a>
            @endcan
            @can('repackcbg.index')
            <a href="{{ route('repackcbg.index') }}" :title="sidebarCollapsed ? 'Repack' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('repackcbg.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('repackcbg.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                    <path d="M12 12l8 -4.5" />
                    <path d="M12 12l0 9" />
                    <path d="M12 12l-8 -4.5" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Repack</span>
            </a>
            @endcan
            @can('gantibarangcbg.index')
            <a href="{{ route('gantibarangcbg.index') }}" :title="sidebarCollapsed ? 'Ganti Barang' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('gantibarangcbg.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('gantibarangcbg.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 10h14l-4 -4" />
                    <path d="M17 14h-14l4 4" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Ganti Barang</span>
            </a>
            @endcan
            @canany(['gc.goodstok', 'gc.badstok', 'gc.rekappersediaan'])
            <a href="{{ route('laporangudangcabang.index') }}" :title="sidebarCollapsed ? 'Laporan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('laporangudangcabang.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('laporangudangcabang.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M9 17l0 -5" />
                    <path d="M12 17l0 -1" />
                    <path d="M15 17l0 -3" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Laporan</span>
            </a>
            @endcanany
        </div>
    </div>
    @endcanany

    <!-- 3. MARKETING -->
    @canany(['penjualan.index', 'pembelianmarketing.index', 'retur.index', 'mkt.penjualan'])
    <div>
        <div class="px-2.5 mb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider" x-show="!sidebarCollapsed">
            Marketing
        </div>
        <div class="my-1.5 border-t border-slate-100" x-show="sidebarCollapsed"></div>
        <div class="space-y-0">
            @can('penjualan.index')
            <a href="{{ route('penjualan.index') }}" :title="sidebarCollapsed ? 'Penjualan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('penjualan.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('penjualan.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 17h-11v-14h-2" />
                    <path d="M6 5l14 1l-1 7h-13" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Penjualan</span>
            </a>
            @endcan
            @can('pembelianmarketing.index')
            <a href="{{ route('pembelianmarketing.index') }}" :title="sidebarCollapsed ? 'Pembelian' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('pembelianmarketing.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('pembelianmarketing.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 3h12l1 6h-14z" />
                    <path d="M9 11v-4" />
                    <path d="M15 11v-4" />
                    <path d="M6 9v11a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2v-11" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Pembelian</span>
            </a>
            @endcan
            @can('retur.index')
            <a href="{{ route('retur.index') }}" :title="sidebarCollapsed ? 'Retur' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('retur.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('retur.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 14l-4 -4l4 -4" />
                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Retur</span>
            </a>
            @endcan
            @can('mkt.penjualan')
            <a href="{{ route('laporanmarketing.index') }}" :title="sidebarCollapsed ? 'Laporan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('laporanmarketing.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('laporanmarketing.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M8 5h10a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                    <path d="M8 3m0 2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2z" />
                    <path d="M9 12h6" />
                    <path d="M9 16h6" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Laporan</span>
            </a>
            @endcan
        </div>
    </div>
    @endcanany

    <!-- 4. KEUANGAN -->
    @canany(['sakasbesar.index', 'kaskecil.index', 'mutasibank.index', 'keu.kaskecil', 'keu.ledger', 'keu.saldokasbesar'])
    <div>
        <div class="px-2.5 mb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider" x-show="!sidebarCollapsed">
            Keuangan
        </div>
        <div class="my-1.5 border-t border-slate-100" x-show="sidebarCollapsed"></div>
        <div class="space-y-0">
            @can('sakasbesar.index')
            <a href="{{ route('sakasbesar.index') }}" :title="sidebarCollapsed ? 'Saldo Awal Kas Besar' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('sakasbesar.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('sakasbesar.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 21l18 0" />
                    <path d="M3 10l18 0" />
                    <path d="M5 6l7 -3l7 3" />
                    <path d="M4 10l0 11" />
                    <path d="M20 10l0 11" />
                    <path d="M8 14l0 3" />
                    <path d="M12 14l0 3" />
                    <path d="M16 14l0 3" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Saldo Awal Kas Besar</span>
            </a>
            @endcan
            @can('kaskecil.index')
            <a href="{{ route('kaskecil.index') }}" :title="sidebarCollapsed ? 'Kas Kecil' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('kaskecil.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('kaskecil.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 9m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" />
                    <path d="M14 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 9v-2a2 2 0 0 0 -2 -2h-10a2 2 0 0 0 -2 2v6a2 2 0 0 0 2 2h2" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Kas Kecil</span>
            </a>
            @endcan
            @can('mutasibank.index')
            <a href="{{ route('mutasibank.index') }}" :title="sidebarCollapsed ? 'Mutasi Bank' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('mutasibank.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('mutasibank.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M17 10h-14l4 -4" />
                    <path d="M7 14h14l-4 4" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Mutasi Bank</span>
            </a>
            @endcan
            @canany(['keu.kaskecil', 'keu.ledger', 'keu.saldokasbesar'])
            <a href="{{ route('laporankeuangan.index') }}" :title="sidebarCollapsed ? 'Laporan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('laporankeuangan.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('laporankeuangan.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M9 12h6" />
                    <path d="M9 16h6" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Laporan</span>
            </a>
            @endcanany
        </div>
    </div>
    @endcanany

    <!-- 5. ACCOUNTING -->
    @canany(['coa.index', 'coa_portax.index', 'saldoawalbukubesar.index', 'jurnalumum.index', 'lk.bukubesar', 'akt.jurnalumum'])
    <div>
        <div class="px-2.5 mb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider" x-show="!sidebarCollapsed">
            Accounting
        </div>
        <div class="my-1.5 border-t border-slate-100" x-show="sidebarCollapsed"></div>
        <div class="space-y-0">
            @can('coa.index')
            <a href="{{ route('coa.index') }}" :title="sidebarCollapsed ? 'COA' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('coa.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('coa.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M15 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M6 15v-1a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v1" />
                    <path d="M12 9l0 3" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">COA</span>
            </a>
            @endcan
            @can('coa_portax.index')
            <a href="{{ route('coaportax.index') }}" :title="sidebarCollapsed ? 'COA Portax' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('coaportax.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('coaportax.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M15 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M6 15v-1a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v1" />
                    <path d="M12 9l0 3" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">COA Portax</span>
            </a>
            @endcan
            @can('saldoawalbukubesar.index')
            <a href="{{ route('saldoawalbukubesar.index') }}" :title="sidebarCollapsed ? 'Saldo Awal Buku Besar' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('saldoawalbukubesar.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('saldoawalbukubesar.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                    <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                    <path d="M3 6l0 13" />
                    <path d="M12 6l0 13" />
                    <path d="M21 6l0 13" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Saldo Awal Buku Besar</span>
            </a>
            @endcan
            @can('jurnalumum.index')
            <a href="{{ route('jurnalumum.index') }}" :title="sidebarCollapsed ? 'Jurnal Umum' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('jurnalumum.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('jurnalumum.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M10 18l5 -5a1.414 1.414 0 0 0 -2 -2l-5 5v2h2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Jurnal Umum</span>
            </a>
            @endcan
            @canany(['lk.bukubesar', 'akt.jurnalumum'])
            <a href="{{ route('laporanaccounting.index') }}" :title="sidebarCollapsed ? 'Laporan' : ''"
               class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('laporanaccounting.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
               :class="{ 'justify-center px-0': sidebarCollapsed }">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('laporanaccounting.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h10a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2z" />
                    <path d="M9 12h6" />
                    <path d="M9 16h6" />
                    <path d="M13 8h2" />
                    <path d="M3 9h1a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-1" />
                </svg>
                <span x-show="!sidebarCollapsed" class="whitespace-nowrap truncate">Laporan</span>
            </a>
            @endcanany
        </div>
    </div>
    @endcanany
</nav>

<!-- Section: Setting & Lainnya -->
<div class="mt-3 mb-1 px-2.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider" 
     x-show="!sidebarCollapsed">
    Pengaturan
</div>
<div class="my-2 border-t border-slate-100" x-show="sidebarCollapsed"></div>

<nav class="space-y-0">
    <!-- Profile (tabler: user-circle) -->
    <a href="{{ route('profile.edit') }}" 
       :title="sidebarCollapsed ? 'Profil Saya' : ''"
       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('profile.edit') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
       :class="{ 'justify-center px-0': sidebarCollapsed }">
        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('profile.edit') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
            <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
            <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
        </svg>
        <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Profil Saya</span>
    </a>

    @hasanyrole('super admin|administrator')
    <!-- User Management & Setting (tabler: users) -->
    <a href="{{ route('users.index') }}" 
       :title="sidebarCollapsed ? 'Data Users' : ''"
       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
       :class="{ 'justify-center px-0': sidebarCollapsed }">
        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('users.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
        </svg>
        <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Data Users</span>
    </a>

    <!-- Roles & Hak Akses (tabler: shield-lock) -->
    <a href="{{ route('roles.index') }}" 
       :title="sidebarCollapsed ? 'Roles & Hak Akses' : ''"
       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('roles.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
       :class="{ 'justify-center px-0': sidebarCollapsed }">
        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('roles.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
            <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
            <path d="M12 12l0 2.5" />
        </svg>
        <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Roles & Hak Akses</span>
    </a>

    <!-- Kelompok Izin (tabler: folder) -->
    <a href="{{ route('permission-groups.index') }}" 
       :title="sidebarCollapsed ? 'Kelompok Izin' : ''"
       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('permission-groups.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
       :class="{ 'justify-center px-0': sidebarCollapsed }">
        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('permission-groups.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
        </svg>
        <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Kelompok Izin</span>
    </a>

    <!-- Daftar Hak Akses (tabler: key) -->
    <a href="{{ route('permissions.index') }}" 
       :title="sidebarCollapsed ? 'Daftar Hak Akses' : ''"
       class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl {{ request()->routeIs('permissions.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-medium' }} text-[13px] transition-colors group"
       :class="{ 'justify-center px-0': sidebarCollapsed }">
        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('permissions.*') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.176a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.176a2 2 0 0 1 .487 -1.306l.099 -.108l6.558 -6.558l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" />
            <path d="M15 9h.01" />
        </svg>
        <span x-show="!sidebarCollapsed" class="whitespace-nowrap">Daftar Hak Akses</span>
    </a>
    @endhasanyrole
</nav>
