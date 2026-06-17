<x-guest-layout>

    {{-- Status --}}
    @if (session('status'))
        <div class="mb-5 flex items-center gap-2 rounded-lg bg-brand-500/10 border border-brand-500/20 px-4 py-3">
            <svg class="w-4 h-4 text-brand-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-brand-400">{{ session('status') }}</p>
        </div>
    @endif

    {{-- Header --}}
    <div class="mb-6">
        <div class="w-12 h-12 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">Recuperar contraseña</h1>
        <p class="text-sm text-gray-500 mt-1 leading-relaxed">
            Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.
        </p>
    </div>

    <form method="POST" action="{{ route('password.email') }}"
          x-data="{ loading: false, sent: false, submit() { this.loading = true; } }"
          @submit="submit">
        @csrf

        <div class="mb-5">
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
                       required autofocus
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm text-gray-100
                              bg-white/[0.04] border border-brand-500/15 placeholder-gray-600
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

        <button type="submit"
                class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg
                       bg-brand-gradient text-white text-sm font-semibold
                       shadow-glow hover:shadow-glow-lg
                       hover:-translate-y-0.5 active:translate-y-0
                       transition-all duration-200"
                :disabled="loading"
                :class="loading ? 'opacity-60 cursor-not-allowed' : ''">
            <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" style="display:none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            <svg x-show="!loading" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
            </svg>
            <span x-text="loading ? 'Enviando...' : 'Enviar enlace'">Enviar enlace</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-brand-500/10 text-center">
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-brand-400 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Volver al inicio de sesión
        </a>
    </div>

</x-guest-layout>
