<!-- ================= FLOATING TOAST NOTIFICATION STACK ================= -->
<div x-data="toastNotification()"
     x-cloak
     @toast.window="add($event.detail)"
     class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 max-w-sm w-full pointer-events-none px-4 sm:px-0">
    
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible"
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-6"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transform ease-in duration-250 transition"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95 translate-x-4"
             class="pointer-events-auto w-full rounded-2xl shadow-xl border p-4 flex flex-col gap-3 relative overflow-hidden transition-all text-white backdrop-blur-md"
             :class="{
                 'bg-emerald-600 border-emerald-500 shadow-emerald-900/25': toast.type === 'success',
                 'bg-rose-600 border-rose-500 shadow-rose-900/25': toast.type === 'error',
                 'bg-amber-500 border-amber-400 shadow-amber-900/25': toast.type === 'warning',
                 'bg-blue-600 border-blue-500 shadow-blue-900/25': toast.type === 'info'
             }">
            
            <div class="flex items-start gap-3.5">
                <!-- Icon based on type -->
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border border-white/25 bg-white/20 text-white shadow-2xs">
                    <!-- Success Icon -->
                    <template x-if="toast.type === 'success'">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                    </template>
                    <!-- Error Icon -->
                    <template x-if="toast.type === 'error'">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9v4" />
                            <path d="M12 16v.01" />
                            <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                        </svg>
                    </template>
                    <!-- Warning Icon -->
                    <template x-if="toast.type === 'warning'">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9v4" />
                            <path d="M12 16v.01" />
                            <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                        </svg>
                    </template>
                    <!-- Info Icon -->
                    <template x-if="toast.type === 'info'">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9h.01" />
                            <path d="M11 12h1v4h1" />
                            <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                        </svg>
                    </template>
                </div>

                <!-- Text Content -->
                <div class="flex-1 min-w-0 pr-2">
                    <h4 class="text-xs sm:text-sm font-bold text-white tracking-tight leading-tight" x-text="toast.title"></h4>
                    <p class="text-xs text-white/90 font-medium mt-1 leading-relaxed" x-text="toast.message"></p>
                </div>

                <!-- Close Button -->
                <button type="button" 
                        @click="remove(toast.id)"
                        class="text-white/70 hover:text-white p-1 rounded-lg hover:bg-white/20 transition-colors shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Progress Bar Tracker -->
            <div class="w-full bg-black/20 h-1 rounded-full overflow-hidden">
                <div class="h-full bg-white/90 transition-all duration-75 ease-linear rounded-full"
                     :style="`width: ${toast.progress}%`"></div>
            </div>
        </div>
    </template>
</div>

<script>
    function toastNotification() {
        return {
            toasts: [],
            add(toast) {
                const id = Date.now() + Math.random();
                const newToast = {
                    id: id,
                    visible: false,
                    type: toast.type || 'success',
                    title: toast.title || (toast.type === 'error' ? 'Terjadi Kesalahan!' : (toast.type === 'warning' ? 'Perhatian!' : 'Berhasil!')),
                    message: toast.message || '',
                    duration: toast.duration || 4500,
                    progress: 100,
                    timer: null,
                    progressTimer: null
                };

                this.toasts.push(newToast);

                setTimeout(() => {
                    const target = this.toasts.find(t => t.id === id);
                    if (target) {
                        target.visible = true;
                    }
                }, 50);

                const startTime = Date.now();
                const duration = newToast.duration;

                newToast.progressTimer = setInterval(() => {
                    const elapsed = Date.now() - startTime;
                    const remaining = Math.max(0, 100 - (elapsed / duration) * 100);
                    const target = this.toasts.find(t => t.id === id);
                    if (target) {
                        target.progress = remaining;
                    }
                    if (remaining <= 0) {
                        clearInterval(newToast.progressTimer);
                    }
                }, 30);

                newToast.timer = setTimeout(() => {
                    this.remove(id);
                }, duration);
            },
            remove(id) {
                const target = this.toasts.find(t => t.id === id);
                if (target) {
                    target.visible = false;
                    if (target.timer) clearTimeout(target.timer);
                    if (target.progressTimer) clearInterval(target.progressTimer);
                    
                    setTimeout(() => {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    }, 300);
                }
            },
            init() {
                window.showToast = (message, type = 'success', title = '') => {
                    this.add({ message, type, title });
                };

                @if(session('success'))
                    this.$nextTick(() => {
                        this.add({
                            type: 'success',
                            title: 'Berhasil!',
                            message: @json(session('success'))
                        });
                    });
                @endif

                @if(session('error'))
                    this.$nextTick(() => {
                        this.add({
                            type: 'error',
                            title: 'Gagal!',
                            message: @json(session('error'))
                        });
                    });
                @endif

                @if(session('warning'))
                    this.$nextTick(() => {
                        this.add({
                            type: 'warning',
                            title: 'Perhatian!',
                            message: @json(session('warning'))
                        });
                    });
                @endif

                @if(session('status'))
                    this.$nextTick(() => {
                        this.add({
                            type: 'info',
                            title: 'Informasi',
                            message: @json(session('status'))
                        });
                    });
                @endif
            }
        };
    }
</script>
