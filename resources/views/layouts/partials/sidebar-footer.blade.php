<div class="pt-3 border-t border-slate-100">
    <div class="flex items-center justify-between p-1.5 rounded-xl hover:bg-slate-50 transition-colors"
         :class="{ 'justify-center': sidebarCollapsed }">
        
        <div class="flex items-center gap-2.5 min-w-0" :class="{ 'justify-center': sidebarCollapsed }">
            <!-- Avatar -->
            <div class="w-10 h-10 min-w-10 min-h-10 max-w-10 max-h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center ring-2 ring-blue-500/20 shrink-0 aspect-square">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="min-w-0" x-show="!sidebarCollapsed">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</span>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold bg-blue-100 text-blue-700 rounded-md">Admin</span>
                </div>
                <div class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}" x-show="!sidebarCollapsed">
            @csrf
            <button type="submit" title="Logout" class="text-slate-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>

    <!-- Progress Bar -->
    <div class="mt-2 px-1" x-show="!sidebarCollapsed">
        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden flex">
            <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 64%"></div>
        </div>
        <div class="flex justify-between items-center text-[10px] text-slate-400 font-semibold mt-1.5">
            <span>Complete profile</span>
            <span class="text-slate-700 font-bold">64%</span>
        </div>
    </div>
</div>
