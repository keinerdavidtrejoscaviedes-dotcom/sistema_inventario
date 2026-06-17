<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InvenPro - Sistema de Inventarios</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --green-50: #f0fdf4;
            --green-100: #dcfce7;
            --green-200: #bbf7d0;
            --green-400: #4ade80;
            --green-500: #22c55e;
            --green-600: #16a34a;
            --green-700: #15803d;
            --green-800: #166534;
            --green-900: #14532d;
            --green-950: #052e16;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #0a0f0a;
            color: #e8f5e9;
            min-height: 100vh;
            overflow-x: hidden;
        }
        /* Background animated grid */
        .bg-grid {
            position: fixed; inset: 0; z-index: 0;
            background-image:
                linear-gradient(rgba(34,197,94,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,0.04) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        .bg-glow {
            position: fixed; inset: 0; z-index: 0;
            background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(34,197,94,0.15), transparent),
                        radial-gradient(ellipse 50% 40% at 80% 80%, rgba(22,163,74,0.1), transparent);
        }
        /* Navbar */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; height: 64px;
            background: rgba(10,15,10,0.8);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(34,197,94,0.12);
        }
        .nav-brand {
            display: flex; align-items: center; gap: 10px;
            font-size: 1.2rem; font-weight: 700; color: #fff;
            text-decoration: none;
        }
        .nav-logo {
            width: 34px; height: 34px; border-radius: 8px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; font-weight: 800; color: white;
            box-shadow: 0 0 12px rgba(34,197,94,0.4);
        }
        .nav-links { display: flex; align-items: center; gap: 0.5rem; }
        .nav-links a {
            padding: 0.45rem 1rem; border-radius: 6px;
            font-size: 0.875rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s;
        }
        .nav-link-ghost { color: #9ca3af; }
        .nav-link-ghost:hover { color: #fff; background: rgba(255,255,255,0.05); }
        .nav-link-primary {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            box-shadow: 0 0 16px rgba(34,197,94,0.3);
        }
        .nav-link-primary:hover { box-shadow: 0 0 24px rgba(34,197,94,0.5); transform: translateY(-1px); }
        /* Hero */
        .hero {
            position: relative; z-index: 10;
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; text-align: center;
            min-height: 100vh; padding: 8rem 1.5rem 4rem;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 0.35rem 1rem; border-radius: 999px;
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.25);
            color: #4ade80; font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.05em; text-transform: uppercase;
            margin-bottom: 1.5rem; animation: fadeIn 0.6s ease both;
        }
        .hero-badge-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #22c55e; animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInDelay { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800; line-height: 1.1;
            color: #fff; max-width: 800px;
            animation: fadeIn 0.7s 0.1s ease both;
        }
        .hero-title span {
            background: linear-gradient(135deg, #4ade80, #22c55e, #86efac);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-sub {
            margin-top: 1.25rem;
            font-size: 1.125rem; color: #9ca3af; max-width: 560px;
            line-height: 1.7; animation: fadeIn 0.7s 0.2s ease both;
        }
        .hero-cta {
            display: flex; align-items: center; gap: 1rem;
            margin-top: 2.5rem; flex-wrap: wrap; justify-content: center;
            animation: fadeIn 0.7s 0.3s ease both;
        }
        .btn-primary {
            padding: 0.8rem 2rem; border-radius: 8px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white; font-weight: 600; font-size: 0.95rem;
            text-decoration: none; border: none; cursor: pointer;
            box-shadow: 0 0 24px rgba(34,197,94,0.35);
            transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 0 36px rgba(34,197,94,0.5); }
        .btn-outline {
            padding: 0.8rem 2rem; border-radius: 8px;
            background: transparent; color: #d1fae5;
            border: 1px solid rgba(34,197,94,0.3);
            font-weight: 500; font-size: 0.95rem;
            text-decoration: none; cursor: pointer;
            transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-outline:hover { background: rgba(34,197,94,0.08); border-color: rgba(34,197,94,0.5); }
        /* Stats bar */
        .stats-bar {
            display: flex; justify-content: center; gap: 2.5rem;
            margin-top: 3.5rem; flex-wrap: wrap;
            animation: fadeIn 0.7s 0.4s ease both;
        }
        .stat-item { text-align: center; }
        .stat-num { font-size: 1.6rem; font-weight: 700; color: #4ade80; }
        .stat-label { font-size: 0.78rem; color: #6b7280; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.05em; }
        /* Features Section */
        .section { position: relative; z-index: 10; padding: 5rem 1.5rem; }
        .section-title {
            text-align: center; font-size: 2rem; font-weight: 700; color: #fff;
            margin-bottom: 0.75rem;
        }
        .section-sub { text-align: center; color: #6b7280; font-size: 0.95rem; margin-bottom: 3rem; }
        .features-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem; max-width: 1100px; margin: 0 auto;
        }
        .feature-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(34,197,94,0.1);
            border-radius: 14px; padding: 1.75rem;
            transition: all 0.3s; position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(34,197,94,0.5), transparent);
            opacity: 0; transition: opacity 0.3s;
        }
        .feature-card:hover { transform: translateY(-4px); border-color: rgba(34,197,94,0.25); background: rgba(34,197,94,0.04); }
        .feature-card:hover::before { opacity: 1; }
        .feature-icon {
            width: 48px; height: 48px; border-radius: 10px;
            background: linear-gradient(135deg, rgba(34,197,94,0.15), rgba(22,163,74,0.1));
            border: 1px solid rgba(34,197,94,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-bottom: 1.1rem;
        }
        .feature-title { font-size: 1rem; font-weight: 600; color: #f0fdf4; margin-bottom: 0.5rem; }
        .feature-desc { font-size: 0.875rem; color: #6b7280; line-height: 1.6; }
        /* Dashboard Preview */
        .preview-section { position: relative; z-index: 10; padding: 2rem 1.5rem 5rem; }
        .preview-window {
            max-width: 900px; margin: 0 auto;
            border-radius: 16px; overflow: hidden;
            border: 1px solid rgba(34,197,94,0.15);
            box-shadow: 0 0 60px rgba(34,197,94,0.08), 0 40px 80px rgba(0,0,0,0.5);
        }
        .preview-bar {
            background: #111911; padding: 0.75rem 1rem;
            display: flex; align-items: center; gap: 0.5rem;
            border-bottom: 1px solid rgba(34,197,94,0.1);
        }
        .preview-dot { width: 12px; height: 12px; border-radius: 50%; }
        .preview-body {
            background: #0d120d; padding: 1.5rem;
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
        }
        .mini-card {
            background: rgba(255,255,255,0.03); border: 1px solid rgba(34,197,94,0.1);
            border-radius: 10px; padding: 1rem;
        }
        .mini-card-label { font-size: 0.7rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
        .mini-card-value { font-size: 1.4rem; font-weight: 700; color: #4ade80; margin-top: 0.25rem; }
        .mini-card-change { font-size: 0.7rem; color: #22c55e; margin-top: 0.2rem; }
        .preview-chart {
            grid-column: span 4; background: rgba(255,255,255,0.02);
            border: 1px solid rgba(34,197,94,0.08); border-radius: 10px;
            padding: 1rem; display: flex; align-items: flex-end; gap: 6px; height: 100px;
        }
        .chart-bar {
            flex: 1; border-radius: 4px 4px 0 0;
            background: linear-gradient(to top, rgba(34,197,94,0.6), rgba(34,197,94,0.15));
        }
        /* CTA Footer */
        .cta-section {
            position: relative; z-index: 10;
            text-align: center; padding: 4rem 1.5rem 6rem;
        }
        .cta-box {
            max-width: 600px; margin: 0 auto;
            background: rgba(34,197,94,0.05);
            border: 1px solid rgba(34,197,94,0.2);
            border-radius: 20px; padding: 3rem 2rem;
            position: relative; overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 50% 0%, rgba(34,197,94,0.1), transparent 70%);
        }
        .cta-title { font-size: 1.75rem; font-weight: 700; color: #fff; margin-bottom: 0.75rem; position: relative; }
        .cta-sub { color: #6b7280; margin-bottom: 2rem; position: relative; }
        /* Footer */
        footer {
            position: relative; z-index: 10;
            text-align: center; padding: 1.5rem;
            border-top: 1px solid rgba(34,197,94,0.08);
            color: #374151; font-size: 0.8rem;
        }
        footer span { color: #22c55e; }
    </style>
</head>
<body>
    <div class="bg-grid"></div>
    <div class="bg-glow"></div>

    <!-- Navbar -->
    <nav>
        <a href="/" class="nav-brand">
            <div class="nav-logo">IP</div>
            InvenPro
        </a>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link-ghost nav-links">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-ghost">Iniciar Sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link-primary">Registrarse</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-badge">
            <span class="hero-badge-dot"></span>
            Sistema Profesional de Inventarios
        </div>
        <h1 class="hero-title">
            Gestiona tu inventario<br>con <span>precisión total</span>
        </h1>
        <p class="hero-sub">
            Controla productos, proveedores, compras, ventas y devoluciones desde una sola plataforma. 
            Toma decisiones inteligentes con datos en tiempo real.
        </p>
        <div class="hero-cta">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-primary">
                    &#9654; Ir al Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-primary">
                    &#10003; Comenzar Gratis
                </a>
                <a href="{{ route('login') }}" class="btn-outline">
                    Iniciar Sesión &rarr;
                </a>
            @endauth
        </div>
        <div class="stats-bar">
            <div class="stat-item"><div class="stat-num">10K+</div><div class="stat-label">Productos</div></div>
            <div class="stat-item"><div class="stat-num">99.9%</div><div class="stat-label">Uptime</div></div>
            <div class="stat-item"><div class="stat-num">500+</div><div class="stat-label">Empresas</div></div>
            <div class="stat-item"><div class="stat-num">Real-time</div><div class="stat-label">Reportes</div></div>
        </div>
    </section>

    <!-- Dashboard Preview -->
    <div class="preview-section">
        <div style="text-align:center; margin-bottom:1.5rem;">
            <p style="font-size:0.8rem; color:#4b5563; text-transform:uppercase; letter-spacing:.1em;">Vista previa del panel</p>
        </div>
        <div class="preview-window">
            <div class="preview-bar">
                <div class="preview-dot" style="background:#ff5f57;"></div>
                <div class="preview-dot" style="background:#febc2e;"></div>
                <div class="preview-dot" style="background:#28c840;"></div>
                <span style="margin-left:1rem; font-size:0.75rem; color:#4b5563;">Dashboard — InvenPro</span>
            </div>
            <div class="preview-body">
                <div class="mini-card">
                    <div class="mini-card-label">Productos</div>
                    <div class="mini-card-value">1,284</div>
                    <div class="mini-card-change">&#8679; +12% este mes</div>
                </div>
                <div class="mini-card">
                    <div class="mini-card-label">Ventas Hoy</div>
                    <div class="mini-card-value">$8,420</div>
                    <div class="mini-card-change">&#8679; +5.3%</div>
                </div>
                <div class="mini-card">
                    <div class="mini-card-label">Stock Bajo</div>
                    <div class="mini-card-value" style="color:#f97316;">14</div>
                    <div class="mini-card-change" style="color:#f97316;">&#9888; Requiere atención</div>
                </div>
                <div class="mini-card">
                    <div class="mini-card-label">Proveedores</div>
                    <div class="mini-card-value">38</div>
                    <div class="mini-card-change">&#8679; Activos</div>
                </div>
                <div class="preview-chart">
                    <div class="chart-bar" style="height:40%;"></div>
                    <div class="chart-bar" style="height:65%;"></div>
                    <div class="chart-bar" style="height:50%;"></div>
                    <div class="chart-bar" style="height:80%;"></div>
                    <div class="chart-bar" style="height:55%;"></div>
                    <div class="chart-bar" style="height:90%;"></div>
                    <div class="chart-bar" style="height:70%;"></div>
                    <div class="chart-bar" style="height:85%;"></div>
                    <div class="chart-bar" style="height:60%;"></div>
                    <div class="chart-bar" style="height:75%;"></div>
                    <div class="chart-bar" style="height:95%;"></div>
                    <div class="chart-bar" style="height:68%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="section">
        <h2 class="section-title">Todo lo que necesitas</h2>
        <p class="section-sub">Módulos completos para gestionar tu negocio de principio a fin</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <div class="feature-title">Control de Productos</div>
                <div class="feature-desc">Gestiona tu catálogo completo con categorías, precios, stocks mínimos y alertas automáticas de reposición.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛒</div>
                <div class="feature-title">Gestión de Compras</div>
                <div class="feature-desc">Registra órdenes de compra, seguimiento de proveedores y control detallado de cada transacción.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💳</div>
                <div class="feature-title">Módulo de Ventas</div>
                <div class="feature-desc">Procesa ventas rápidamente, genera facturas y controla el flujo de caja con reportes detallados.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔄</div>
                <div class="feature-title">Devoluciones y Garantías</div>
                <div class="feature-desc">Administra devoluciones de clientes y garantías de productos con trazabilidad completa.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <div class="feature-title">Movimientos de Inventario</div>
                <div class="feature-desc">Historial completo de entradas, salidas y ajustes. Nunca pierdas el rastro de tu inventario.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👥</div>
                <div class="feature-title">Roles y Permisos</div>
                <div class="feature-desc">Control de acceso granular por roles. Administra quién puede ver y modificar cada parte del sistema.</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-box">
            <h2 class="cta-title">Listo para empezar</h2>
            <p class="cta-sub">Crea tu cuenta en segundos y toma el control total de tu inventario.</p>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-primary">Ir al Dashboard &rarr;</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary">Crear Cuenta Gratuita &rarr;</a>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} <span>InvenPro</span> &mdash; Sistema de Gestión de Inventarios. Todos los derechos reservados.
    </footer>

</body>
</html>
