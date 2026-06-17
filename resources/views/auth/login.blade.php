<x-guest-layout>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-5 flex items-center gap-2 rounded-lg bg-brand-500/10 border border-brand-500/20 px-4 py-3">
            <svg class="w-4 h-4 text-brand-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-brand-400">{{ session('status') }}</p>
        </div>
    @endif

    {{-- Header --}}
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-white">Bienvenido de vuelta</h1>
        <p class="text-sm text-gray-500 mt-1">Ingresa tus credenciales para continuar</p>
    </div>

    <form method="POST" action="{{ route('login') }}"
          x-data="{
              showPassword: false,
              loading: false,
              submit() { this.loading = true; }
          }"
          @submit="submit">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                Correo electrónico
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <input id="email" name="email" type="email"
                       value="{{ old('email') }}"
                       placeholder="tu@correo.com"
                       required autofocus autocomplete="username"
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm text-gray-100
                              bg-white/[0.04] border border-brand-500/15
                              placeholder-gray-600
                              focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                              transition duration-200" />
            </div>
            @error('email')
                <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-5">
            <label for="password" class="block text-xs font-medium text-gray-400 mb-1.5 tracking-wide uppercase">
                Contraseña
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <input id="password" name="password"
                       :type="showPassword ? 'text' : 'password'"
                       placeholder="••••••••"
                       required autocomplete="current-password"
                       class="w-full pl-10 pr-11 py-2.5 rounded-lg text-sm text-gray-100
                              bg-white/[0.04] border border-brand-500/15
                              placeholder-gray-600
                              focus:outline-none focus:border-brand-500/50 focus:ring-2 focus:ring-brand-500/10
                              transition duration-200" />
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600 hover:text-brand-400 transition-colors">
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <svg x-show="showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="display:none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-400 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Remember + Forgot --}}
        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center gap-2 cursor-pointer group">
                <input type="checkbox" name="remember" id="remember_me"
                       class="w-4 h-4 rounded border-brand-500/30 bg-white/5 text-brand-500
                              focus:ring-brand-500/20 focus:ring-offset-0 cursor-pointer" />
                <span class="text-xs text-gray-500 group-hover:text-gray-300 transition-colors select-none">
                    Mantener sesión
                </span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-xs text-brand-400 hover:text-brand-300 transition-colors">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg
                       bg-brand-gradient text-white text-sm font-semibold
                       shadow-glow hover:shadow-glow-lg
                       hover:-translate-y-0.5 active:translate-y-0
                       transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="loading"
                :class="loading ? 'opacity-60 cursor-not-allowed' : ''">
            <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            <span x-text="loading ? 'Entrando...' : 'Iniciar sesión'">Iniciar sesión</span>
            <svg x-show="!loading" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </button>
    </form>

    {{-- Register link --}}
    @if (Route::has('register'))
        <div class="mt-6 pt-5 border-t border-brand-500/10 text-center">
            <p class="text-xs text-gray-600">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="text-brand-400 font-medium hover:text-brand-300 transition-colors ml-1">
                    Crear cuenta nueva
                </a>
            </p>
        </div>
    @endif

</x-guest-layout>
