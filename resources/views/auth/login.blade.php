@php
    $domain = request()->getHost();
    $companies = [
        'intirasapanganpersada.portax.my.id' => 'PT. INTIRASA PANGAN PERSADA',
        'asiabogordistribusi.portax.my.id' => 'PT. ASIA BOGOR DISTRIBUSI',
        'suburmakmurutama.portax.my.id' => 'PT. SUBUR MAKMUR UTAMA',
        'bantenmajujaya.portax.my.id' => 'PT. BANTEN MAJU JAYA',
        'suburmakmuralami.portax.my.id' => 'PT. SUBUR MAKMUR ALAMI',
        'garutcahayaperkasa.portax.my.id' => 'PT. GARUT CAHAYA PERKASA',
        'intisaricapsaicindo.portax.my.id' => 'PT. INTI SARI CAPSAICINDO',
        'intirasalamisejahtera.portax.my.id' => 'PT. INTIRASA ALAMI SEJAHTERA',
        'cakrawalapangandistribusi.portax.my.id' => 'PT. CAKRAWALA PANGAN DISTRIBUSI',
        'langgengkaryaabhinaya.portax.my.id' => 'PT. LANGGENG KARYA ABHINAYA',
        'rasautamagemilang.portax.my.id' => 'PT. RASA UTAMA GEMILANG',
        'pangansemarangsejahtera.portax.my.id' => 'PT. PANGAN SEMARANG SEJAHTERA',
        'makmuranugrahdistribusindo.portax.my.id' => 'PT. MAKMUR ANUGRAH DISTRIBUSINDO',
        'cahayarianggalunggung.portax.my.id' => 'PT. CAHAYA RIANG GALUNGGUNG',
        'makmurpermata.portax.my.id' => 'CV. MAKMUR PERMATA',
    ];
    $companyName = $companies[$domain] ?? 'Portax';
@endphp

<x-guest-layout>
    <x-slot:title>Login | {{ $companyName }}</x-slot:title>
    <div class="min-h-screen w-full bg-white flex flex-col lg:grid lg:grid-cols-12 font-sans selection:bg-blue-500 selection:text-white">
        
        <!-- LEFT PANEL: LOGIN FORM (7 cols on lg) -->
        <div class="w-full lg:col-span-6 xl:col-span-7 px-6 py-8 sm:px-12 sm:py-10 md:px-16 md:py-12 lg:px-20 lg:py-12 flex flex-col justify-between min-h-screen">
            
            <!-- Brand / Logo Header -->
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center shadow-md shadow-blue-500/30">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <span class="{{ $companyName !== 'Portax' ? 'text-base sm:text-lg' : 'text-2xl' }} font-black tracking-tight text-slate-900">{{ $companyName }}<span class="text-blue-600">.</span></span>
            </div>

            <!-- Form Section -->
            <div class="w-full max-w-[420px] mx-auto my-auto py-8">
                    <!-- Heading -->
                    <div class="text-center mb-8">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Sign in to
                            @if ($companyName !== 'Portax')
                                <span class="block text-lg sm:text-xl text-blue-600 mt-1">{{ $companyName }}</span>
                            @else
                                Portax
                            @endif
                        </h1>
                        <p class="text-sm sm:text-base text-slate-400 mt-2 font-medium">Send, spend and manage smarter</p>
                    </div>

                    <!-- Social Login Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                        <button type="button" class="flex items-center justify-center gap-2.5 px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 shadow-sm transition-all hover:border-slate-300">
                            <!-- Google Icon -->
                            <svg class="w-4 h-4" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                            </svg>
                            <span>Sign In with Google</span>
                        </button>
                        <button type="button" class="flex items-center justify-center gap-2.5 px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 shadow-sm transition-all hover:border-slate-300">
                            <!-- Apple Icon -->
                            <svg class="w-4 h-4 fill-current text-slate-900" viewBox="0 0 24 24">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.38c.62-.75 1.04-1.8 0.93-2.85-.9.04-1.99.6-2.63 1.35-.57.65-1.06 1.71-.93 2.73 1.01.08 2.02-.48 2.63-1.23z"/>
                            </svg>
                            <span>Sign In with Apple</span>
                        </button>
                    </div>

                    <!-- Divider -->
                    <div class="relative flex items-center justify-center mb-6">
                        <div class="border-t border-slate-200 w-full"></div>
                        <span class="bg-white px-3 text-xs font-medium text-slate-400 uppercase tracking-wider absolute">Or with email</span>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-xl border border-green-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ showPassword: false }">
                        @csrf

                        <!-- Email Input -->
                        <div>
                            <div class="relative">
                                <input id="email" 
                                       type="text" 
                                       name="email" 
                                       value="{{ old('email', 'admin@portax.test') }}" 
                                       required 
                                       autofocus 
                                       placeholder="Username atau Email" 
                                       autocomplete="username"
                                       class="w-full px-4 py-3.5 bg-white rounded-xl border border-slate-200 text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all @error('email') border-red-500 @enderror" />
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs text-red-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div>
                            <div class="relative">
                                <input id="password" 
                                       :type="showPassword ? 'text' : 'password'" 
                                       name="password" 
                                       value="password"
                                       required 
                                       placeholder="••••••••" 
                                       autocomplete="current-password"
                                       class="w-full px-4 py-3.5 pr-11 bg-white rounded-xl border border-slate-200 text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all @error('password') border-red-500 @enderror" />
                                
                                <!-- Toggle Password Visibility -->
                                <button type="button" 
                                        @click="showPassword = !showPassword" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors">
                                    <!-- Eye Open -->
                                    <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <!-- Eye Closed -->
                                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs text-red-500 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                                <input id="remember_me" 
                                       type="checkbox" 
                                       name="remember" 
                                       checked
                                       class="w-4 h-4 rounded text-blue-600 border-slate-300 focus:ring-blue-500 transition-colors">
                                <span class="ms-2 text-xs sm:text-sm font-semibold text-slate-700 group-hover:text-slate-900 transition-colors">Remember me</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs sm:text-sm font-bold text-blue-600 hover:text-blue-700 transition-colors">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>

                        <!-- Sign In Button -->
                        <div class="pt-2">
                            <button type="submit" class="w-full py-3.5 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 hover:shadow-blue-600/40 transition-all transform active:scale-[0.99] text-sm sm:text-base">
                                Sign In
                            </button>
                        </div>
                    </form>

                    <!-- Sign Up Link -->
                    <div class="mt-8 text-center">
                        <p class="text-xs sm:text-sm text-slate-500 font-medium">
                            Don't have an account? 
                            <a href="{{ route('register') }}" class="text-slate-900 hover:text-blue-600 font-bold transition-colors">
                                Sign Up
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="flex items-center justify-between text-xs text-slate-400 font-medium pt-4">
                    <a href="#" class="hover:text-slate-600 transition-colors">Privacy Policy</a>
                    <span>Copyright {{ date('Y') }}</span>
                </div>
            </div>

            <!-- RIGHT PANEL: BLUE HERO & FLOATING UI MOCKUP (5/6 cols on lg) -->
            <div class="hidden lg:flex lg:col-span-6 xl:col-span-5 bg-gradient-to-br from-blue-600 to-blue-700 p-10 flex-col justify-between relative overflow-hidden text-white select-none">
                
                <!-- Background Pattern / Dots -->
                <div class="absolute top-6 right-6 opacity-20 flex flex-col gap-1.5">
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                </div>
                <div class="absolute bottom-6 left-6 opacity-20 flex flex-col gap-1.5">
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                    <div class="flex gap-1.5"><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div><div class="w-1.5 h-1.5 rounded-full bg-white"></div></div>
                </div>

                <!-- Abstract Decorative Shapes -->
                <div class="absolute top-1/4 -right-12 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-10 right-10 w-40 h-40 bg-blue-400/20 rounded-full blur-xl pointer-events-none"></div>

                <!-- FLOATING UI SHOWCASE -->
                <div class="relative z-10 my-auto py-6">
                    
                    <!-- Main Mockup Card (Send Money) -->
                    <div class="w-[320px] mx-auto bg-white rounded-2xl p-5 shadow-2xl text-slate-800 relative transition-transform hover:scale-[1.02] duration-300">
                        
                        <!-- Header -->
                        <div class="text-center mb-4">
                            <h3 class="text-sm font-bold text-slate-900">Send Money</h3>
                            <p class="text-[10px] text-slate-400">Please enter user information that you want to send and enter an amount</p>
                        </div>

                        <!-- Recent Contact -->
                        <div class="mb-4">
                            <div class="text-[11px] font-bold text-slate-700 mb-2">Recent Contact</div>
                            <div class="flex items-center justify-between">
                                <!-- Add Button -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-8 h-8 rounded-full border border-dashed border-slate-300 flex items-center justify-center text-slate-400 hover:border-slate-400 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </div>
                                    <span class="text-[9px] font-medium text-slate-500">Add</span>
                                </div>
                                <!-- User 1 -->
                                <div class="flex flex-col items-center gap-1">
                                    <img class="w-8 h-8 rounded-full object-cover ring-1 ring-slate-100" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Francene" />
                                    <span class="text-[9px] font-medium text-slate-600">Francene</span>
                                </div>
                                <!-- User 2 (Selected) -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="relative">
                                        <img class="w-8 h-8 rounded-full object-cover ring-2 ring-blue-600 p-0.5" src="https://images.unsplash.com/photo-1517841905240-472988babdf9?w=100&auto=format&fit=crop&q=80" alt="Cyndy" />
                                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-blue-600 rounded-full border border-white"></div>
                                    </div>
                                    <span class="text-[9px] font-bold text-blue-600">Cyndy. L</span>
                                </div>
                                <!-- User 3 -->
                                <div class="flex flex-col items-center gap-1">
                                    <img class="w-8 h-8 rounded-full object-cover ring-1 ring-slate-100" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" alt="Roselle" />
                                    <span class="text-[9px] font-medium text-slate-600">Roselle</span>
                                </div>
                                <!-- User 4 -->
                                <div class="flex flex-col items-center gap-1">
                                    <img class="w-8 h-8 rounded-full object-cover ring-1 ring-slate-100" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&auto=format&fit=crop&q=80" alt="Tanner" />
                                    <span class="text-[9px] font-medium text-slate-600">Tanner. S</span>
                                </div>
                            </div>
                        </div>

                        <!-- Choose Method -->
                        <div>
                            <div class="flex items-center justify-between text-[11px] mb-2">
                                <span class="font-bold text-slate-700">Choose Method</span>
                                <span class="text-[10px] text-slate-400 font-semibold cursor-pointer hover:text-slate-600">Add +</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mb-3">
                                <!-- Visa mini card -->
                                <div class="p-2 border border-blue-500/40 bg-blue-50/40 rounded-xl flex items-center justify-between">
                                    <div>
                                        <div class="text-[9px] font-extrabold text-blue-900 uppercase">Visa</div>
                                        <div class="text-[8px] text-slate-400">•••• 4242</div>
                                    </div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-600"></div>
                                </div>
                                <!-- Blue debit card mock -->
                                <div class="p-2 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-xl text-white flex flex-col justify-between shadow-sm">
                                    <div class="flex items-center justify-between text-[7px] font-semibold opacity-80">
                                        <span>Debit</span>
                                        <span>VISA</span>
                                    </div>
                                    <div class="text-[10px] font-bold tracking-tight mt-1">$24,098.00</div>
                                </div>
                            </div>

                            <!-- Input Amount Mock -->
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-2 flex items-center justify-between">
                                <div>
                                    <div class="text-[8px] text-slate-400 uppercase font-bold">Enter amount</div>
                                    <div class="text-xs font-bold text-slate-900">$1,240.00</div>
                                </div>
                                <div class="flex items-center gap-1 bg-white px-1.5 py-0.5 rounded-md shadow-xs border border-slate-100">
                                    <span class="text-[10px]">🇺🇸</span>
                                    <span class="text-[9px] font-bold text-slate-600">USD</span>
                                </div>
                            </div>
                        </div>

                        <!-- FLOATING BADGE 1: Total Balance (Top Right) -->
                        <div class="absolute -top-6 -right-8 bg-white/95 backdrop-blur-md py-2.5 px-3.5 rounded-xl shadow-xl border border-slate-100 flex flex-col gap-0.5 animate-bounce-subtle">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-[9px] font-semibold text-slate-400">Total Balance</span>
                                <div class="w-1.5 h-1.5 rounded-full bg-slate-300"></div>
                            </div>
                            <div class="text-sm font-extrabold text-blue-600 tracking-tight">$56,476.00 <span class="text-[9px] font-medium text-slate-400">USD</span></div>
                            <div class="flex items-center gap-1 text-[8px] font-bold text-emerald-500">
                                <span>↗ 2.05%</span>
                                <span class="text-slate-300 font-normal">February 05, 2026</span>
                            </div>
                        </div>

                        <!-- FLOATING BADGE 2: Cash Back Notification (Bottom Left) -->
                        <div class="absolute -bottom-4 -left-10 bg-white/95 backdrop-blur-md py-2 px-3 rounded-xl shadow-xl border border-slate-100 flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                $
                            </div>
                            <div>
                                <div class="text-[10px] font-bold text-slate-800">Daniel</div>
                                <div class="text-[8px] text-slate-400">You've earned cashback!</div>
                            </div>
                            <div class="text-[10px] font-bold text-emerald-500">+$10.00</div>
                        </div>

                    </div>
                </div>

                <!-- Footer Text & Carousel Dots -->
                <div class="text-center relative z-10 max-w-sm mx-auto">
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight mb-2">Get better with money</h2>
                    <p class="text-xs sm:text-sm text-blue-100 leading-relaxed opacity-90 mb-6 font-normal">
                        {{ $companyName }} helps you set saving goals, earn cash back offers, get paychecks up to two days early, and manage tax reports seamlessly.
                    </p>
                    <!-- Indicators -->
                    <div class="flex items-center justify-center gap-1.5">
                        <div class="w-6 h-1.5 bg-white rounded-full"></div>
                        <div class="w-1.5 h-1.5 bg-white/40 rounded-full"></div>
                        <div class="w-1.5 h-1.5 bg-white/40 rounded-full"></div>
                    </div>
                </div>

            </div>

        </div>
</x-guest-layout>
