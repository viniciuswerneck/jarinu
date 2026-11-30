{{-- Página de erro independente: sem banco, sem Vite, para funcionar até quando o site está fora. --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') · Tem em Jarinu</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
               font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #1e293b;
               background: linear-gradient(180deg, #fef9ec 0%, #fbf8f1 55%, #e8f5ee 100%); }
        main { max-width: 460px; text-align: center; }
        .code { margin: 24px 0 0; font-size: 13px; font-weight: 700; letter-spacing: .2em; color: #c2410c; text-transform: uppercase; }
        h1 { margin: 8px 0 0; font-family: Georgia, "Times New Roman", serif; font-size: clamp(28px, 6vw, 40px); line-height: 1.15; color: #0f3d27; }
        p { margin: 16px 0 0; font-size: 17px; line-height: 1.6; color: #475569; }
        .actions { margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        a { display: inline-block; border-radius: 999px; padding: 12px 22px; font-size: 15px; font-weight: 600; text-decoration: none; }
        .primary { background: #1f7a4d; color: #fff; }
        .primary:hover { background: #15603b; }
        .secondary { color: #1f7a4d; box-shadow: inset 0 0 0 1px #b7dcc6; }
        .secondary:hover { background: #fff; }
        a:focus-visible { outline: 2px solid #1f7a4d; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <a href="/" aria-label="Tem em Jarinu, página inicial" style="padding:0">
            <svg width="64" height="64" viewBox="0 0 48 48" aria-hidden="true"><defs><clipPath id="r"><rect width="48" height="48" rx="12"/></clipPath></defs><g clip-path="url(#r)"><rect width="48" height="48" fill="#1f7a4d"/><circle cx="31" cy="19" r="7" fill="#f2b33d"/><path d="M0 34c7-7 13-9 19-6s10 3 15-2 10-5 14-2v24H0Z" fill="#4fb076"/><path d="M0 39c8-4 15-5 22-2s13 2 19-2c3-2 5-2 7-1v14H0Z" fill="#154f34"/></g></svg>
        </a>
        @hasSection('code')
            <p class="code">Erro @yield('code')</p>
        @else
            <p class="code">@yield('eyebrow')</p>
        @endif
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a class="primary" href="/">Voltar para o início</a>
            @hasSection('secondary')
                @yield('secondary')
            @else
                <a class="secondary" href="/guia">Ver o guia</a>
            @endif
        </div>
    </main>
</body>
</html>
