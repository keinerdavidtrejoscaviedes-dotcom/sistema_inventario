<x-guest-layout>

    {{-- Script for Alpine.js Form State --}}
    <script>
        function registerForm() {
            return {
                step: 1,
                showPassword: false,
                showConfirm: false,
                loading: false,
                
                name: @json(old('name', '')),
                apellido: @json(old('apellido', '')),
                telefono: @json(old('telefono', '')),
                direccion: @json(old('direccion', '')),
                email: @json(old('email', '')),
                password: '',
                password_confirmation: '',

                init() {
                    // Si hay errores de validación del backend para los campos del Paso 2, abrir en Paso 2
                    const hasStep2Errors = {{ $errors->has('email') || $errors->has('password') || $errors->has('password_confirmation') ? 'true' : 'false' }};
                    if (hasStep2Errors) {
                        this.step = 2;
                    }
                },

                get isStep1Valid() {
                    return this.name && this.name.trim().length >= 3;
                },

                get meetsMinLength() { return this.password.length >= 8; },
                get meetsUppercase() { return /[A-Z]/.test(this.password); },
                get meetsNumber() { return /[0-9]/.test(this.password); },
                get meetsSpecial() { return /[^A-Za-z0-9]/.test(this.password); },
                
                get passwordStrength() {
                    let s = 0;
                    if (this.meetsMinLength) s++;
                    if (this.meetsUppercase) s++;
                    if (this.meetsNumber) s++;
                    if (this.meetsSpecial) s++;
                    return s;
                },

                get isEmailValid() {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(this.email.trim());
                },

                get isStep2Valid() {
                    return this.isEmailValid && 
                           this.meetsMinLength && 
                           this.password === this.password_confirmation;
                },

                nextStep() {
                    if (this.isStep1Valid) {
                        this.step = 2;
                    }
                },

                prevStep() {
                    this.step = 1;
                },

                submit(e) {
                    if (!this.isStep1Valid || !this.isStep2Valid) {
                        e.preventDefault();
                        return;
                    }
                    this.loading = true;
                }
            };
        }
    </script>

    {{-- Header --}}
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-white tracking-tight">Crear cuenta</h1>
        <p class="text-sm text-gray-400 mt-1">Regístrate en InvenPro en solo dos pasos</p>
    </div>

    <form method="POST" action="{{ route('register') }}"
          x-data="registerForm()"
          @submit="submit">
        @csrf

        {{-- Step Progress Indicator --}}
        <div class="mb-6 relative flex items-center justify-between px-2">
            <!-- Connecting line background -->
            <div class="absolute top-1/2 left-0 w-full h-[2px] bg-white/5 -translate-y-1/2 z-0 rounded-full"></div>
            
            <!-- Connecting line active progress -->
            <div class="absolute top-1/2 left-0 h-[2px] bg-brand-gradient shadow-glow-sm -translate-y-1/2 z-0 rounded-full transition-all duration-500"
                 :style="step === 2 ? 'width: 100%' : 'width: 50%'"></div>

            <!-- Step 1 Button -->
            <button type="button" @click="step = 1" class="relative z-10 flex flex-col items-center focus:outline-none group">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 border-2"
                     :class="step === 1 
                        ? 'bg-dark-50 border-brand-500 text-brand-400 shadow-glow-sm scale-110' 
                        : 'bg-brand-500 border-brand-500 text-white'">
                    <span x-show="step === 1">1</span>
                    <svg x-show="step === 2" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="text-[10px] uppercase font-bold tracking-wider mt-1.5 transition-colors duration-300"
                      :class="step === 1 ? 'text-brand-400' : 'text-gray-500'">
                    Personales
                </span>
            </button>

            <!-- Step 2 Button -->
            <button type="button" @click="if(isStep1Valid) step = 2" :disabled="!isStep1Valid" 
                    class="relative z-10 flex flex-col items-center focus:outline-none group disabled:opacity-50 disabled:cursor-not-allowed">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 border-2"
                     :class="step === 2 
                        ? 'bg-dark-50 border-brand-500 text-brand-400 shadow-glow-sm scale-110' 
                        : 'bg-dark-50 border-white/10 text-gray-500'">
                    <span>2</span>
                </div>
                <span class="text-[10px] uppercase font-bold tracking-wider mt-1.5 transition-colors duration-300"
                      :class="step === 2 ? 'text-brand-400' : 'text-gray-500'">
                    Seguridad
                </span>
            </button>
        </div>

        {{-- STEP 1: Datos Personales --}}
        <div x-show="step === 1"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-[-20px]"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-[20px]"
             class="space-y-4">

            {{-- Nombre completo --}}
            <div>
                <label for="name" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Nombre completo <span class="text-brand-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </div>
                    <input id="name" name="name" type="text"
                           x-model="name"
                           placeholder="Juan"
                           required autofocus autocomplete="given-name"
                           class="w-full pl-10 pr-10 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                    <!-- Client-side Validation Indicator -->
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" x-show="isStep1Valid">
                        <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Apellido --}}
            <div>
                <label for="apellido" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Apellido
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </div>
                    <input id="apellido" name="apellido" type="text"
                           x-model="apellido"
                           placeholder="Pérez"
                           autocomplete="additional-name"
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                </div>
                @error('apellido')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Teléfono --}}
            <div>
                <label for="telefono" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Teléfono
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.502-5.112-3.79-6.614-6.614l1.293-.97c.362-.272.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                    </div>
                    <input id="telefono" name="telefono" type="tel"
                           x-model="telefono"
                           placeholder="3001234567"
                           autocomplete="tel"
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                </div>
                @error('telefono')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Dirección --}}
            <div>
                <label for="direccion" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Dirección
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25c0-4.136 3.364-7.5 7.5-7.5s7.5 3.364 7.5 7.5z" />
                        </svg>
                    </div>
                    <input id="direccion" name="direccion" type="text"
                           x-model="direccion"
                           placeholder="Calle 10 # 5-40"
                           autocomplete="street-address"
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                </div>
                @error('direccion')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Botón Siguiente --}}
            <button type="button" @click="nextStep()" :disabled="!isStep1Valid"
                    class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg
                           bg-brand-gradient text-white text-sm font-semibold
                           shadow-glow hover:shadow-glow-lg disabled:opacity-50 disabled:cursor-not-allowed
                           hover:-translate-y-0.5 active:translate-y-0 disabled:hover:translate-y-0
                           transition-all duration-200 mt-6 group">
                <span>Siguiente paso</span>
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </button>
        </div>

        {{-- STEP 2: Credenciales de Acceso --}}
        <div x-show="step === 2"
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-[20px]"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-[-20px]"
             class="space-y-4"
             style="display: none;">

            {{-- Email --}}
            <div>
                <label for="email" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Correo electrónico <span class="text-brand-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                    </div>
                    <input id="email" name="email" type="email"
                           x-model="email"
                           placeholder="tu@correo.com"
                           required autocomplete="username"
                           class="w-full pl-10 pr-10 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                    <!-- Client-side Validation Indicator -->
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" x-show="isEmailValid">
                        <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Contraseña <span class="text-brand-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </div>
                    <input id="password" name="password"
                           :type="showPassword ? 'text' : 'password'"
                           placeholder="Mínimo 8 caracteres"
                           required autocomplete="new-password"
                           x-model="password"
                           class="w-full pl-10 pr-11 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                    <!-- Toggle button -->
                    <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600 hover:text-brand-400 transition-colors">
                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <svg x-show="showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>

                {{-- Interactive Strength indicators checklist --}}
                <div x-show="password.length > 0" class="mt-2.5 space-y-1 bg-white/[0.02] border border-white/5 rounded-lg p-2.5" style="display:none">
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Requisitos de contraseña:</p>
                    <div class="grid grid-cols-2 gap-x-3 gap-y-1 text-xs">
                        <div class="flex items-center gap-1.5 transition-colors duration-200" :class="meetsMinLength ? 'text-brand-400 font-medium' : 'text-gray-600'">
                            <svg class="w-3.5 h-3.5 transition-all duration-200" :class="meetsMinLength ? 'scale-110' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" x-show="meetsMinLength"/>
                                <circle cx="12" cy="12" r="2" fill="currentColor" x-show="!meetsMinLength"/>
                            </svg>
                            <span>8+ caracteres</span>
                        </div>
                        <div class="flex items-center gap-1.5 transition-colors duration-200" :class="meetsUppercase ? 'text-brand-400 font-medium' : 'text-gray-600'">
                            <svg class="w-3.5 h-3.5 transition-all duration-200" :class="meetsUppercase ? 'scale-110' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" x-show="meetsUppercase"/>
                                <circle cx="12" cy="12" r="2" fill="currentColor" x-show="!meetsUppercase"/>
                            </svg>
                            <span>Una mayúscula</span>
                        </div>
                        <div class="flex items-center gap-1.5 transition-colors duration-200" :class="meetsNumber ? 'text-brand-400 font-medium' : 'text-gray-600'">
                            <svg class="w-3.5 h-3.5 transition-all duration-200" :class="meetsNumber ? 'scale-110' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" x-show="meetsNumber"/>
                                <circle cx="12" cy="12" r="2" fill="currentColor" x-show="!meetsNumber"/>
                            </svg>
                            <span>Un número</span>
                        </div>
                        <div class="flex items-center gap-1.5 transition-colors duration-200" :class="meetsSpecial ? 'text-brand-400 font-medium' : 'text-gray-600'">
                            <svg class="w-3.5 h-3.5 transition-all duration-200" :class="meetsSpecial ? 'scale-110' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" x-show="meetsSpecial"/>
                                <circle cx="12" cy="12" r="2" fill="currentColor" x-show="!meetsSpecial"/>
                            </svg>
                            <span>Carácter especial</span>
                        </div>
                    </div>
                </div>

                @error('password')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                    Confirmar contraseña <span class="text-brand-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                    </div>
                    <input id="password_confirmation" name="password_confirmation"
                           :type="showConfirm ? 'text' : 'password'"
                           placeholder="Repite tu contraseña"
                           required autocomplete="new-password"
                           x-model="password_confirmation"
                           class="w-full pl-10 pr-11 py-2.5 rounded-lg text-sm text-gray-100
                                  bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
                                  focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                                  transition duration-200" />
                    <!-- Toggle button -->
                    <button type="button" @click="showConfirm = !showConfirm"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600 hover:text-brand-400 transition-colors">
                        <svg x-show="!showConfirm" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <svg x-show="showConfirm" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                    <!-- Match Indicator -->
                    <div class="absolute inset-y-0 right-10 pr-3 flex items-center pointer-events-none"
                         x-show="password_confirmation.length > 0 && password === password_confirmation">
                        <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <!-- Client Match Warning -->
                <p x-show="password_confirmation.length > 0 && password !== password_confirmation"
                   class="mt-1.5 text-xs text-amber-400 flex items-center gap-1"
                   style="display:none">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Las contraseñas no coinciden
                </p>
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 mt-6">
                <button type="button" @click="prevStep()"
                        class="flex-[1] flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-lg
                               border border-white/10 text-gray-400 hover:text-white hover:bg-white/5
                               transition-all duration-200 text-sm font-semibold">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Atrás</span>
                </button>
                
                <button type="submit" :disabled="!isStep2Valid || loading"
                        class="flex-[2] flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg
                               bg-brand-gradient text-white text-sm font-semibold
                               shadow-glow hover:shadow-glow-lg disabled:opacity-50 disabled:cursor-not-allowed
                               hover:-translate-y-0.5 active:translate-y-0 disabled:hover:translate-y-0
                               transition-all duration-200">
                    <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <span x-text="loading ? 'Registrando...' : 'Registrar'">Registrar</span>
                    <svg x-show="!loading" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </div>
        </div>
    </form>

    {{-- Login link --}}
    <div class="mt-6 pt-4 border-t border-brand-500/10 text-center">
        <p class="text-xs text-gray-600">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-brand-400 font-medium hover:text-brand-300 transition-colors ml-1">
                Iniciar sesión
            </a>
        </p>
    </div>

</x-guest-layout>
