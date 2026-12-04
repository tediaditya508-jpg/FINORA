<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1729">
        <title>@yield('code') · FINORA</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=plus+jakarta+sans:500,600,700,800&display=swap" rel="stylesheet">
        <style>
            * { box-sizing: border-box; }

            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                padding: 24px;
                background:
                    radial-gradient(circle at 50% 12%, rgb(20 184 166 / 0.16), transparent 46%),
                    radial-gradient(circle at 12% 88%, rgb(52 211 153 / 0.08), transparent 44%),
                    radial-gradient(circle at 88% 100%, rgb(79 70 229 / 0.12), transparent 46%),
                    #f6f8fb;
                color: #0b1729;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                font-size: 14px;
                line-height: 1.55;
            }

            .aurora {
                position: fixed;
                inset: 0;
                z-index: -1;
                background:
                    radial-gradient(circle at 18% 12%, rgb(20 184 166 / 0.14), transparent 42%),
                    radial-gradient(circle at 85% 90%, rgb(79 70 229 / 0.12), transparent 44%);
            }

            .card {
                width: min(100%, 520px);
                padding: 40px 32px 32px;
                border: 1px solid #e2e8f0;
                border-radius: 24px;
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(10px);
                box-shadow: 0 24px 70px rgb(15 23 42 / 0.08);
                text-align: center;
                animation: error-card-in 420ms cubic-bezier(0.22, 1, 0.36, 1) backwards;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                color: #0b1729;
            }

            .mark {
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                border-radius: 12px;
                background: linear-gradient(135deg, #2dd4bf, #10b981);
                color: #fff;
                font-size: 18px;
                font-weight: 800;
                box-shadow: 0 10px 24px rgb(20 184 166 / 0.3);
            }

            .brand strong {
                font-size: 16px;
                letter-spacing: 0.2em;
            }

            .code {
                display: block;
                margin-top: 30px;
                color: #0d9488;
                font-size: 64px;
                font-weight: 800;
                line-height: 1;
                letter-spacing: -0.04em;
            }

            h1 {
                margin: 14px 0 0;
                font-size: 22px;
                letter-spacing: -0.02em;
            }

            p {
                margin: 10px auto 0;
                max-width: 380px;
                color: #64748b;
                font-size: 14px;
                line-height: 1.7;
            }

            .actions {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                margin-top: 26px;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 10px 18px;
                border-radius: 11px;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none;
                transition: transform 150ms ease, box-shadow 150ms ease, background 150ms ease;
            }

            .btn:hover { transform: translateY(-1px); }

            .btn-primary {
                background: linear-gradient(135deg, #14b8a6, #0d9488);
                color: #fff;
                box-shadow: 0 8px 18px rgb(20 184 166 / 0.22);
            }

            .btn-secondary {
                border: 1px solid #e2e8f0;
                background: #fff;
                color: #334155;
            }

            .hint {
                margin-top: 22px;
                padding-top: 16px;
                border-top: 1px solid #f1f5f9;
                color: #94a3b8;
                font-size: 11px;
            }

            @keyframes error-card-in {
                from { opacity: 0; transform: translateY(12px) scale(0.98); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }

            @media (prefers-reduced-motion: reduce) {
                * { transition: none !important; animation: none !important; }
            }
        </style>
    </head>
    <body>
        <div class="aurora" aria-hidden="true"></div>

        <main class="card">
            <a href="{{ url('/') }}" class="brand" aria-label="FINORA">
                <span class="mark">F</span>
                <strong>FINORA</strong>
            </a>

            <span class="code">@yield('code')</span>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>

            <div class="actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke FINORA</a>
                @endif
                <a href="{{ url('/') }}" class="btn btn-secondary">Halaman Utama</a>
            </div>

            <p class="hint">Jika masalah berulang, hubungi administrator dan sertakan kode kesalahan di atas.</p>
        </main>
    </body>
</html>
