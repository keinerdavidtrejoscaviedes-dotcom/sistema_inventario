<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'InvenPro') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-dark-100 text-gray-100 min-h-screen flex items-center justify-center overflow-hidden relative">

    {{-- Animated background grid --}}
    <div class="fixed inset-0 z-0 bg-grid-pattern bg-grid opacity-100"></div>

    {{-- Glow blobs --}}
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-[600px] h-[400px] rounded-full bg-brand-500/10 blur-3xl -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-1/4 w-[500px] h-[350px] rounded-full bg-brand-600/8 blur-3xl translate-y-1/2"></div>
    </div>

    {{-- Main wrapper --}}
    <div class="relative z-10 flex w-full max-w-4xl mx-4 my-8 min-h-[560px] rounded-2xl overflow-hidden
                border border-brand-500/15 shadow-2xl shadow-black/60">

        {{-- Left decorative panel --}}
        <div class="hidden md:flex flex-col justify-between flex-1 bg-dark-300/80 border-r border-brand-500/10
                    p-10 relative overflow-hidden backdrop-blur-sm">

            {{-- inner glow --}}
            <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-brand-500/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -right-16 w-56 h-56 rounded-full bg-brand-600/10 blur-3xl pointer-events-none"></div>

            {{-- Brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 no-underline group z-10">
                <div class="w-9 h-9 rounded-[9px] bg-brand-gradient flex items-center justify-center
                            text-sm font-extrabold text-white shadow-glow group-hover:shadow-glow-lg transition-shadow">
                    IP
                </div>
                <span class="text-lg font-bold text-white">InvenPro</span>
            </a>

            {{-- Content --}}
            <div class="z-10 space-y-3">
                <h2 class="text-2xl font-bold text-white leading-tight">
                    Control total de tu<br>
                    <span class="bg-gradient-to-r from-brand-400 to-brand-300 bg-clip-text text-transparent">
                        inventario
                    </span>
                </h2>
                <p class="text-sm text-gray-500 leading-relaxed max-w-xs">
                    Gestiona productos, compras, ventas y más desde un solo lugar con precisión en tiempo real.
                </p>
            </div>

            {{-- Feature list --}}
            <div class="z-10 space-y-3">
                @foreach(['Gestión de productos y categorías', 'Control de compras y proveedores', 'Módulo de ventas y devoluciones', 'Reportes y movimientos en tiempo real'] as $feat)
                <div class="flex items-center gap-2.5">
                    <div class="w-5 h-5 rounded-full bg-brand-500/15 border border-brand-500/30
                                flex items-center justify-center flex-shrink-0">
                        <svg class="w-2.5 h-2.5 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-xs text-gray-400">{{ $feat }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Right: form --}}
        <div class="w-full md:w-[400px] flex-shrink-0 bg-dark-50/95 backdrop-blur-sm flex flex-col justify-center px-8 py-10">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
