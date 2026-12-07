<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' . config('app.name', 'Portax') : config('app.name', 'Portax') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @stack('styles')
</head>
<body class="font-sans antialiased bg-[#FAFAFC] text-slate-800 selection:bg-blue-600 selection:text-white overflow-x-hidden">
    <div class="min-h-screen w-full flex" 
         x-data="{ 
             sidebarCollapsed: false, 
             mobileSidebarOpen: false 
         }">
        
        <!-- ================= BACKDROP (MOBILE) ================= -->
        <div x-show="mobileSidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-200" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition-opacity ease-linear duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             @click="mobileSidebarOpen = false" 
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 lg:hidden"
             style="display: none;"></div>

        <!-- ================= MASTER SIDEBAR ================= -->
        <aside id="main-sidebar"
               :class="{
                   'translate-x-0': mobileSidebarOpen, 
                   '-translate-x-full lg:translate-x-0': !mobileSidebarOpen,
                   'lg:w-20 lg:px-2': sidebarCollapsed,
                   'lg:w-64 xl:w-72 lg:px-4': !sidebarCollapsed
               }" 
               class="fixed lg:static inset-y-0 left-0 z-50 bg-white border-r border-slate-200/80 p-3 flex flex-col justify-between shrink-0 transition-all duration-300 ease-in-out h-screen overflow-hidden w-64 shadow-xl lg:shadow-none">
            
            <div class="flex-1 min-h-0 flex flex-col">
                @include('layouts.partials.sidebar-nav')
            </div>

            <div class="shrink-0">
                @include('layouts.partials.sidebar-footer')
            </div>
        </aside>

        <!-- ================= MASTER MAIN AREA ================= -->
        <main class="flex-1 flex flex-col h-screen overflow-y-auto bg-[#FAFAFC] min-w-0">
            
            <!-- TOP NAVBAR (Clean Universal Header) -->
            <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 py-4 sm:py-4.5 flex items-center justify-between gap-4">
                
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button @click="mobileSidebarOpen = true" class="lg:hidden p-2.5 text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- App / Portal Badge / Quick Context -->
                    <div class="flex items-center gap-2.5 text-[13px] font-medium text-slate-500">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-500/20"></span>
                        <span class="font-bold text-slate-900 tracking-tight">Portax System</span>
                        <span class="text-slate-300">/</span>
                        <span class="text-slate-600 font-semibold hidden sm:inline">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    </div>
                </div>

                <!-- Global Navbar Right Utilities (Search, Notification, AI Support) -->
                <div class="flex items-center gap-3">
                    <!-- Quick Global Search Bar -->
                    <div class="relative hidden sm:block w-52 md:w-72">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" placeholder="Cari menu, transaksi, atau data..." class="w-full pl-10 pr-11 py-2 bg-slate-50/80 hover:bg-slate-50 focus:bg-white rounded-xl border border-slate-200 text-xs font-medium placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all shadow-2xs" />
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">
                            ⌘+K
                        </span>
                    </div>

                    <!-- Notification -->
                    <button class="p-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 transition-colors shadow-2xs relative">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="w-2 h-2 bg-blue-600 rounded-full absolute top-2 right-2 ring-2 ring-white"></span>
                    </button>

                    <!-- AI Support Button -->
                    <button class="flex items-center gap-2 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/25 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span>AI Support</span>
                    </button>
                </div>
            </header>

            <!-- PAGE CONTENT INJECTION -->
            <div class="px-4 sm:px-6 lg:px-8 pt-3 sm:pt-4 pb-8 flex-1">
                {{ $slot }}
            </div>

        </main>
    </div>

    <!-- FLOATING TOAST NOTIFICATIONS -->
    @include('layouts.partials.toast')

    <!-- PERSIST SIDEBAR SCROLL POSITION ACROSS PAGE NAVIGATION -->
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar-nav-scroll');
            if (sidebar) {
                const savedPos = sessionStorage.getItem('sidebar_scroll_pos');
                if (savedPos !== null) {
                    sidebar.scrollTop = parseInt(savedPos, 10);
                }
                sidebar.addEventListener('scroll', function() {
                    sessionStorage.setItem('sidebar_scroll_pos', sidebar.scrollTop);
                }, { passive: true });

                window.addEventListener('beforeunload', function() {
                    sessionStorage.setItem('sidebar_scroll_pos', sidebar.scrollTop);
                });
            }
        })();
    </script>
    <!-- jQuery, Select2, Lucide Icons & SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.initPortaxSelect2 = function(root) {
            if (!window.jQuery || !window.jQuery.fn.select2) return;
            const $ = window.jQuery;
            const scope = root instanceof Element ? root : document;
            const selector = [
                'select[name="kode_salesman"]',
                'select[name="kode_cabang"]',
                'select[name="kode_akun"]',
                'select[name="kode_akun_dari"]',
                'select[name="kode_akun_sampai"]',
                'select[name="kode_pelanggan"]',
                'select[name="kode_produk"]',
                'select.select2'
            ].join(', ');

            scope.querySelectorAll(selector).forEach(function(el) {
                if (el.closest('template') || el.hasAttribute('data-no-select2')) return;
                const $el = $(el);
                if ($el.hasClass('select2-hidden-accessible')) return;

                const isSmall = el.classList.contains('h-[34px]');
                $el.select2({
                    width: '100%',
                    dropdownParent: $(document.body)
                });

                const $container = $el.next('.select2-container');
                if (isSmall && $container.length) {
                    $container.addClass('portax-select2-sm');
                }

                $el.on('select2:select select2:clear', function() {
                    if (el._s2Syncing) return;
                    el._s2Syncing = true;
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                    el._s2Syncing = false;
                });
            });
        };

        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) {
                lucide.createIcons();
            }
            window.initPortaxSelect2(document);

            let s2Raf = null;
            const observer = new MutationObserver(function() {
                if (s2Raf) return;
                s2Raf = requestAnimationFrame(function() {
                    s2Raf = null;
                    window.initPortaxSelect2(document);
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });
        });
    </script>
    @stack('scripts')
</body>
</html>
