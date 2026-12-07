<x-app-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <x-slot:actions>
        <!-- Search Bar -->
        <div class="relative hidden sm:block w-48 md:w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" placeholder="Search" class="w-full pl-9 pr-11 py-2 bg-slate-50/80 hover:bg-slate-50 focus:bg-white rounded-xl border border-slate-200 text-xs font-medium placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all shadow-2xs" />
            <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-[10px] font-semibold text-slate-400">
                ⌘+F
            </span>
        </div>

        <!-- Action Icon 1 (View/Apps) -->
        <button class="p-2 bg-white border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 transition-colors shadow-2xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </button>

        <!-- Action Icon 2 (Notification) -->
        <button class="p-2 bg-white border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 transition-colors shadow-2xs relative">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span class="w-1.5 h-1.5 bg-blue-600 rounded-full absolute top-1.5 right-1.5"></span>
        </button>

        <!-- AI Support Button -->
        <button class="flex items-center gap-1.5 px-3.5 sm:px-4 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-500/25 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span>AI Support</span>
        </button>
    </x-slot:actions>

    <div class="space-y-6">
                
                <!-- ACTION BUTTONS ROW -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <button class="flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                            <span>Create Automation</span>
                        </button>
                        <button class="flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                            </svg>
                            <span>Customize</span>
                        </button>
                    </div>

                    <button class="flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 py-1">
                        <span class="text-base font-normal">+</span> Add Notes
                    </button>
                </div>

                <!-- ================= 4 TOP STAT METRIC CARDS ================= -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <!-- Card 1: Blue Gradient Hero Card (Efficiency) -->
                    <div class="bg-gradient-to-br from-blue-600 via-blue-600 to-indigo-700 rounded-2xl p-5 text-white shadow-lg shadow-blue-500/15 relative overflow-hidden flex flex-col justify-between min-h-[145px]">
                        <div class="flex items-center justify-between text-xs font-medium opacity-90">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Business Autonomous Reports
                            </span>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-black tracking-tight">92% Efficiency</div>
                            <div class="flex items-center gap-1 text-[10px] font-semibold text-blue-100 mt-1">
                                <span>↑ 24.2% vs last week</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Automation Running -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between min-h-[145px]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Automation Running</h4>
                                <p class="text-[10px] text-slate-400">Actions currently being executed</p>
                            </div>
                            <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-slate-900 tracking-tight">86 <span class="text-xs font-semibold text-slate-400">runs</span></div>
                            <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                                <span>Recently added: <strong class="text-slate-700">Sheets</strong></span>
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Weekly Revenue -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between min-h-[145px]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Weekly Revenue</h4>
                                <p class="text-[10px] text-slate-400">Across all active products</p>
                            </div>
                            <div class="w-7 h-7 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 font-bold text-xs shrink-0">
                                $
                            </div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-slate-900 tracking-tight">$ 12,450</div>
                            <div class="flex items-center justify-between text-[10px] font-semibold text-emerald-600 mt-1">
                                <span>↑ 8.2% vs last week</span>
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Orders Fulfilled -->
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between min-h-[145px]">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Orders Fulfilled</h4>
                                <p class="text-[10px] text-slate-400">Across 3 sales channels</p>
                            </div>
                            <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                            </div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-slate-900 tracking-tight">118 <span class="text-xs font-semibold text-slate-400">orders</span></div>
                            <div class="flex items-center justify-between text-[10px] font-semibold text-emerald-600 mt-1">
                                <span>↑ 5% ahead of daily avg</span>
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ================= MIDDLE SECTION: CHARTS & TRAFFIC ================= -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    
                    <!-- LEFT: Workflow Performance Chart (7 cols) -->
                    <div class="lg:col-span-7 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Workflow Performance</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">Performance of your active automations</p>
                                </div>
                            </div>
                            <button class="text-slate-400 hover:text-slate-600 p-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
                            </button>
                        </div>

                        <!-- Stepped Chart Simulation with Tooltip -->
                        <div class="relative w-full h-56 flex flex-col justify-between pt-2 pb-2">
                            <!-- Floating Tooltip -->
                            <div class="absolute top-2 left-[32%] sm:left-[38%] bg-white/95 backdrop-blur-md px-3 py-2 rounded-xl shadow-lg border border-slate-100 text-[10px] z-10 w-44">
                                <div class="flex items-center justify-between text-slate-400 text-[9px] mb-1">
                                    <span>05 December 2026</span>
                                </div>
                                <div class="font-bold text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>98% Success</span>
                                    <span class="text-emerald-500 font-extrabold">↑ 16.2%</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-600">
                                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span> Automation</span>
                                    <span class="text-red-500 font-bold">↓ 4.7%</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-600">
                                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Revenue</span>
                                    <span class="text-emerald-500 font-bold">↑ 20.9%</span>
                                </div>
                            </div>

                            <!-- SVG Stepped / Area Chart -->
                            <svg class="w-full h-40" viewBox="0 0 500 150" fill="none" preserveAspectRatio="none">
                                <!-- Grid lines -->
                                <line x1="0" y1="20" x2="500" y2="20" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="3 3" />
                                <line x1="0" y1="60" x2="500" y2="60" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="3 3" />
                                <line x1="0" y1="100" x2="500" y2="100" stroke="#F1F5F9" stroke-width="1" stroke-dasharray="3 3" />
                                <line x1="0" y1="140" x2="500" y2="140" stroke="#E2E8F0" stroke-width="1" />

                                <!-- Stepped Line (Blue) -->
                                <path d="M 0 80 L 50 80 L 50 120 L 100 120 L 100 30 L 170 30 L 170 80 L 250 80 L 250 130 L 320 130 L 320 30 L 420 30 L 420 80 L 500 80" 
                                      stroke="#2563EB" stroke-width="2.5" fill="none" stroke-linejoin="round" />

                                <!-- Fill gradient below -->
                                <path d="M 0 80 L 50 80 L 50 120 L 100 120 L 100 30 L 170 30 L 170 80 L 250 80 L 250 130 L 320 130 L 320 30 L 420 30 L 420 80 L 500 80 L 500 140 L 0 140 Z" 
                                      fill="url(#blue-gradient-fluid)" opacity="0.08" />

                                <defs>
                                    <linearGradient id="blue-gradient-fluid" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#2563EB" />
                                        <stop offset="100%" stop-color="#2563EB" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                            </svg>

                            <!-- Days Label -->
                            <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold px-2">
                                <span>Mon</span>
                                <span>Tue</span>
                                <span>Wed</span>
                                <span>Thu</span>
                                <span>Fri</span>
                                <span>Sat</span>
                                <span>Sun</span>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: Business Traffics (5 cols) -->
                    <div class="lg:col-span-5 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Business Traffics</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">Keep an eye to your business orders</p>
                                </div>
                            </div>
                            <button class="text-slate-400 hover:text-slate-600 p-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
                            </button>
                        </div>

                        <!-- Progress Bar & Target -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between text-xs mb-2">
                                <span class="font-bold text-slate-800">240K / 500K M <span class="font-normal text-slate-400">Traffic targets</span></span>
                                <span class="text-emerald-500 font-extrabold text-[11px]">↑ 5.2% vs yesterday</span>
                            </div>

                            <!-- Multi-segment Striped Progress Bar -->
                            <div class="w-full h-5 rounded-xl flex gap-1 overflow-hidden p-0.5 bg-slate-100">
                                <div class="bg-blue-600 rounded-lg h-full" style="width: 65%;"></div>
                                <div class="bg-emerald-500 rounded-lg h-full" style="width: 25%;"></div>
                                <div class="bg-slate-300 rounded-lg h-full" style="width: 10%;"></div>
                            </div>
                        </div>

                        <!-- Platforms Table Breakdown -->
                        <div class="space-y-3 text-xs">
                            <div class="flex items-center justify-between text-[10px] text-slate-400 font-bold border-b border-slate-100 pb-1.5">
                                <span>Platforms</span>
                                <div class="flex gap-6">
                                    <span class="w-12 text-right">Yesterday</span>
                                    <span class="w-12 text-right">Today</span>
                                    <span class="w-12 text-right">Growth</span>
                                </div>
                            </div>

                            <!-- Website -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                                    <span class="font-semibold text-slate-700">Website</span>
                                </div>
                                <div class="flex gap-6 text-[11px] font-medium">
                                    <span class="w-12 text-right text-slate-500">1,23K</span>
                                    <span class="w-12 text-right font-bold text-slate-900">10,24K</span>
                                    <span class="w-12 text-right font-bold text-emerald-500">↑ 34.7%</span>
                                </div>
                            </div>

                            <!-- Marketplace -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                    <span class="font-semibold text-slate-700">Marketplace</span>
                                </div>
                                <div class="flex gap-6 text-[11px] font-medium">
                                    <span class="w-12 text-right text-slate-500">590</span>
                                    <span class="w-12 text-right font-bold text-slate-900">180K</span>
                                    <span class="w-12 text-right font-bold text-emerald-500">↑ 80.5%</span>
                                </div>
                            </div>

                            <!-- Retail POS -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-slate-700"></div>
                                    <span class="font-semibold text-slate-700">Retail POS</span>
                                </div>
                                <div class="flex gap-6 text-[11px] font-medium">
                                    <span class="w-12 text-right text-slate-500">986</span>
                                    <span class="w-12 text-right font-bold text-slate-900">598</span>
                                    <span class="w-12 text-right font-bold text-red-500">↓ 15.6%</span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- ================= BOTTOM SECTION: 3 CARDS ================= -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
                    
                    <!-- BOTTOM 1: Conversion Funnel (4 cols) -->
                    <div class="lg:col-span-4 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Conversion Funnel</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">Track user journey through flow</p>
                                </div>
                            </div>

                            <!-- Tabs -->
                            <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl mb-4 text-[10px] font-bold">
                                <button class="flex-1 py-1.5 rounded-lg bg-white shadow-xs text-blue-600 text-center">Website</button>
                                <button class="flex-1 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 text-center">Marketplace</button>
                                <button class="flex-1 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 text-center">Retails</button>
                            </div>

                            <!-- Metric Grid 2x2 -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mb-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        Visitors
                                    </div>
                                    <div class="text-base font-black text-slate-900">3,218</div>
                                </div>

                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mb-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        Added to Cart
                                    </div>
                                    <div class="text-base font-black text-slate-900">412</div>
                                </div>

                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mb-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                        Checkout
                                    </div>
                                    <div class="text-base font-black text-slate-900">184</div>
                                </div>

                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mb-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Completed
                                    </div>
                                    <div class="text-base font-black text-slate-900">118</div>
                                </div>
                            </div>
                        </div>

                        <a href="#" class="mt-4 flex items-center justify-between text-xs font-bold text-slate-600 hover:text-blue-600 transition-colors pt-2 border-t border-slate-100">
                            <span>See monthly reports</span>
                            <span>→</span>
                        </a>
                    </div>

                    <!-- BOTTOM 2: Customer Sentiment Gauge (4 cols) -->
                    <div class="lg:col-span-4 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Customer Sentiment</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">Aggregated from reviews & chats</p>
                                </div>
                            </div>

                            <!-- Semi Circle Radial Gauge Simulation -->
                            <div class="relative flex flex-col items-center justify-center my-2">
                                <svg class="w-48 h-28" viewBox="0 0 200 110">
                                    <!-- Background arc -->
                                    <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#E2E8F0" stroke-width="16" stroke-linecap="round" />
                                    <!-- Active arc (Blue to Cyan) -->
                                    <path d="M 20 100 A 80 80 0 0 1 156 50" fill="none" stroke="#2563EB" stroke-width="16" stroke-linecap="round" />
                                </svg>
                                
                                <div class="absolute bottom-1 flex flex-col items-center text-center">
                                    <div class="text-2xl font-black text-slate-900 tracking-tight">4.6 <span class="text-slate-400 text-sm font-semibold">/ 5.0</span></div>
                                    <div class="text-[10px] text-slate-400 font-medium">This month's score</div>
                                </div>
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="flex items-center justify-around text-[10px] pt-3 border-t border-slate-100">
                            <div class="flex flex-col items-center">
                                <span class="flex items-center gap-1 font-semibold text-slate-600"><span class="w-2 h-2 rounded-full bg-blue-600"></span> Positive</span>
                                <span class="font-bold text-slate-900 mt-0.5">82%</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="flex items-center gap-1 font-semibold text-slate-600"><span class="w-2 h-2 rounded-full bg-blue-300"></span> Neutral</span>
                                <span class="font-bold text-slate-900 mt-0.5">11%</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="flex items-center gap-1 font-semibold text-slate-600"><span class="w-2 h-2 rounded-full bg-slate-300"></span> Negative</span>
                                <span class="font-bold text-slate-900 mt-0.5">5%</span>
                            </div>
                        </div>
                    </div>

                    <!-- BOTTOM 3: Activities Feeds (4 cols) -->
                    <div class="lg:col-span-4 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Activities Feeds</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">Real time business updates</p>
                                </div>
                            </div>

                            <!-- List of Feed Items -->
                            <div class="space-y-3">
                                
                                <!-- Item 1 -->
                                <div class="flex items-start gap-2.5">
                                    <div class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </div>
                                    <div class="text-[11px] leading-snug">
                                        <span class="text-slate-600">AI generated report for <strong class="text-slate-900">Sales Overview</strong></span>
                                        <div class="text-[9px] text-slate-400">2m ago</div>
                                    </div>
                                </div>

                                <!-- Item 2 -->
                                <div class="flex items-start gap-2.5">
                                    <img class="w-6 h-6 rounded-full object-cover shrink-0 mt-0.5 ring-1 ring-slate-100" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" alt="Mike" />
                                    <div class="text-[11px] leading-snug">
                                        <span class="text-slate-600"><strong class="text-slate-900">Mike Rowen</strong> changed execution time in Sales.</span>
                                        <div class="text-[9px] text-slate-400">10m ago</div>
                                    </div>
                                </div>

                                <!-- Item 3 -->
                                <div class="flex items-start gap-2.5">
                                    <div class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div class="text-[11px] leading-snug">
                                        <span class="text-slate-600">Workflow <strong class="text-slate-900">Invoice Sync</strong> completed successfully.</span>
                                        <div class="text-[9px] text-slate-400">17m ago</div>
                                    </div>
                                </div>

                                <!-- Item 4 -->
                                <div class="flex items-start gap-2.5">
                                    <img class="w-6 h-6 rounded-full object-cover shrink-0 mt-0.5 ring-1 ring-slate-100" src="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&auto=format&fit=crop&q=80" alt="Natalie" />
                                    <div class="text-[11px] leading-snug">
                                        <span class="text-slate-600"><strong class="text-slate-900">Natalie</strong> set revenue gap up to 10% in Sales Automation.</span>
                                        <div class="text-[9px] text-slate-400">1h ago</div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

            </div>
    </div>
</x-app-layout>
