<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplicación')</title>
    <style>
        /* Estilos inyectados para evitar compilar CSS: */
        :root{
          --bg: #ffffff;
          --card: #ffffff;
          --brand: #b91c1c;
          --muted: #6b7280;
          --danger: #dc2626;
        }

        html,body{height:100%;margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial;background:var(--bg);color:#111827}

        .site-header{border-bottom:1px solid #f3f4f6;padding:1.25rem 0;background:#fff}
        .site-header .brand{color:var(--brand);font-weight:800;font-size:1.25rem;padding-left:1.25rem}

        .auth-container{min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem}
        .card{width:100%;max-width:420px;background:var(--card);box-shadow:0 10px 30px rgba(0,0,0,0.06);border-radius:10px;padding:1.75rem}
        .title{font-size:1.6rem;margin:0 0 1rem 0;color:#0f172a;text-align:center;font-weight:700}

        .form{display:flex;flex-direction:column;gap:0.75rem}
        .label{display:flex;flex-direction:column;font-size:0.9rem;color:var(--muted)}
        .input{margin-top:0.35rem;padding:0.6rem 0.75rem;border:1px solid #e6e9ef;border-radius:8px;font-size:0.95rem}
        .input[readonly]{background:#f8fafc}

        .checkbox{font-size:0.9rem;color:var(--muted);display:flex;align-items:center;gap:0.5rem}
        .actions{display:flex;align-items:center;justify-content:center;margin-top:0.75rem;gap:0.5rem}
        .actions .link{display:block;margin-top:0.5rem;text-align:center}
        .btn{background:var(--brand);color:white;padding:0.75rem;border-radius:8px;border:none;cursor:pointer;width:100%;font-weight:600}
        .btn:hover{filter:brightness(0.95)}
        .link{color:var(--brand);font-size:0.95rem;text-decoration:none}

        .alert{padding:0.6rem 0.75rem;border-radius:8px;font-size:0.95rem}
        .alert.success{background:#ecfdf5;color:#065f46;border:1px solid #bbf7d0}
        .alert.error{background:#fff1f2;color:var(--danger);border:1px solid #fecaca}
        .notice{background:#f9fafb;padding:0.6rem;border-radius:8px;border:1px solid #e5e7eb}
        .muted{color:var(--muted);font-size:0.85rem}

        @media (max-width:480px){.card{margin:0 1rem;padding:1rem}}
    </style>
</head>
<body>
    <div class="page">
        <header class="site-header">
            <div class="container" style="display:flex;align-items:center;justify-content:space-between;">
                <div class="brand">LA SUERTE</div>
                <nav>
                    @auth
                        <a href="{{ route('clientes.registrar.form') }}" class="link" style="margin-right:1rem">Registrar Cliente</a>
                        <form method="POST" action="{{ route('cerrar-sesion') }}" style="display:inline">
                            @csrf
                            <button class="link" style="background:none;border:none;padding:0;color:var(--muted);cursor:pointer">Cerrar sesión</button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('iniciar-sesion.form') }}" class="link">Iniciar sesión</a>
                    @endguest
                </nav>
            </div>
        </header>

        <main class="auth-container">
            <div class="card">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
