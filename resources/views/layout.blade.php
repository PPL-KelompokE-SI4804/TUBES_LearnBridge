<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ request()->routeIs('login') ? '#101d37' : '#163b67' }}">
    <title>{{ $title ?? 'LearnBridge' }}</title>
    <style>
        :root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Arial,sans-serif;color:#1c2841;background:#f4f7fb;font-synthesis:none;text-rendering:optimizeLegibility}
        *{box-sizing:border-box}
        body{margin:0}
        .top{background:#163b67;color:white;padding:15px 5vw;display:flex;justify-content:space-between;align-items:center}
        .top a{color:white;text-decoration:none;font-weight:700}
        .wrap{max-width:1100px;margin:32px auto;padding:0 20px}
        .card{background:white;border:1px solid #e4eaf2;border-radius:12px;padding:20px;margin:14px 0;box-shadow:0 4px 14px #14345b0a}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}
        .grid .card{margin:0}
        .btn{display:inline-block;border:0;border-radius:8px;padding:10px 14px;background:#1d67ad;color:#fff;text-decoration:none;cursor:pointer;font-weight:600}
        .btn.secondary{background:#e9f1fa;color:#164a7b}
        input,textarea,select{display:block;width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:7px;margin:6px 0 14px;font:inherit}
        label{font-weight:600;font-size:.92rem}
        table{width:100%;border-collapse:collapse;font-size:.9rem}
        th,td{text-align:left;padding:10px;border-bottom:1px solid #e8edf3;vertical-align:top}
        th{color:#40556d}.muted{color:#64748b}
        .success{padding:12px;background:#e8f7ef;color:#17633c;border-radius:8px}
        .error{color:#b42318}.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
        .pill{display:inline-block;padding:4px 9px;border-radius:20px;background:#e9f1fa;color:#164a7b;font-size:.8rem}
        h1{margin-top:0}

        /* Login page */
        .auth-screen{min-height:100vh;background:#101d37;color:#18243b}
        .auth-main{min-height:100vh;padding:clamp(20px,5vw,72px);display:grid;place-items:center;position:relative;overflow:hidden;background:radial-gradient(ellipse at 12% 15%,#1c416b 0,transparent 34%),radial-gradient(ellipse at 91% 88%,#163b5b 0,transparent 35%),#101d37}
        .auth-main:before,.auth-main:after{content:"";position:absolute;border:1px solid #ffffff12;border-radius:50%;pointer-events:none}
        .auth-main:before{width:570px;height:570px;top:-360px;right:-110px}.auth-main:after{width:440px;height:440px;bottom:-320px;left:-180px}
        .auth-alerts{width:min(100%,1040px);position:relative;z-index:2}
        .auth-alerts .success,.auth-alerts .card.error{margin:0 0 18px;border-radius:14px}
        .auth-shell{position:relative;z-index:1;width:min(100%,1040px);min-height:620px;display:grid;grid-template-columns:1.06fr .94fr;background:#fff;border:1px solid #ffffff22;border-radius:28px;overflow:hidden;box-shadow:0 35px 100px #050b18aa}
        .auth-visual{position:relative;isolation:isolate;display:flex;flex-direction:column;justify-content:space-between;padding:clamp(30px,5vw,58px);overflow:hidden;color:white;background:linear-gradient(145deg,#143b63 0%,#102b4a 48%,#10243e 100%)}
        .auth-visual:before{content:"";position:absolute;z-index:-1;width:380px;height:380px;border-radius:50%;background:#2dd4bf18;filter:blur(2px);top:18%;left:19%}
        .auth-brand{display:inline-flex;align-items:center;gap:12px;color:white;text-decoration:none;font-size:1.1rem;font-weight:800;letter-spacing:-.03em}
        .auth-logo{width:42px;height:42px;display:grid;place-items:center;border:1px solid #b3f1e34d;border-radius:14px;background:linear-gradient(145deg,#56dfc4,#1faeaa);box-shadow:0 8px 24px #26c9b536}
        .auth-logo svg{width:25px;height:25px}
        .auth-copy{max-width:430px;margin-top:22px}
        .auth-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #ffffff24;border-radius:999px;color:#b4f3e8;background:#ffffff0c;font-size:.76rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase}
        .auth-eyebrow:before{content:"";width:7px;height:7px;border-radius:50%;background:#50dfc1;box-shadow:0 0 12px #50dfc1}
        .auth-copy h2{max-width:440px;margin:20px 0 14px;font-size:clamp(2.2rem,4vw,3.35rem);line-height:1.06;letter-spacing:-.055em}
        .auth-copy h2 span{color:#61dec5}
        .auth-copy p{max-width:390px;margin:0;color:#c2d1e1;font-size:1rem;line-height:1.75}
        .auth-art{width:min(100%,430px);align-self:center;margin:10px 0 -8px;filter:drop-shadow(0 22px 36px #08152566)}
        .auth-footnote{color:#a9bdcf;font-size:.78rem;letter-spacing:.02em}
        .auth-panel{display:flex;flex-direction:column;justify-content:center;padding:clamp(32px,5.3vw,66px);background:linear-gradient(165deg,#fff 0%,#fbfdff 100%)}
        .auth-mobile-brand{display:none}
        .auth-heading .kicker{margin:0 0 10px;color:#169b91;font-size:.78rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
        .auth-heading h1{margin:0;color:#15243b;font-size:clamp(2rem,3vw,2.55rem);letter-spacing:-.05em;line-height:1.1}
        .auth-heading p{margin:12px 0 30px;color:#718096;font-size:.95rem;line-height:1.6}
        .auth-form label{display:block;margin:0 0 8px;color:#253650;font-size:.86rem;font-weight:700}
        .auth-input-wrap{position:relative;margin-bottom:19px}
        .auth-input-wrap svg{position:absolute;top:16px;left:15px;width:18px;height:18px;color:#8a9bb0;pointer-events:none}
        .auth-form input[type=email],.auth-form input[type=password],.auth-form input#password[type=text]{height:52px;margin:0;padding:0 15px 0 45px;border:1px solid #dce5ef;border-radius:13px;background:#fbfdff;color:#192b45;font-size:.94rem;transition:border-color .18s,box-shadow .18s,background .18s}
        .auth-form input[type=email]:focus,.auth-form input[type=password]:focus,.auth-form input#password[type=text]:focus{outline:none;border-color:#35bcae;background:white;box-shadow:0 0 0 4px #36c6b31c}
        .auth-form input#password{padding-right:92px}
        .auth-password-toggle{position:absolute;top:10px;right:10px;height:32px;padding:0 8px;border:0;border-radius:7px;background:transparent;color:#138d88;font:inherit;font-size:.76rem;font-weight:750;cursor:pointer}
        .auth-password-toggle:hover{background:#e9f8f5}
        .auth-password-toggle:focus-visible{outline:3px solid #36c6b366;outline-offset:2px}
        .auth-options{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 24px;color:#65758a;font-size:.84rem}
        .auth-form label.auth-remember{display:flex;align-items:center;gap:9px;margin:0;cursor:pointer;font-weight:500;color:#65758a}
        .auth-form label.auth-remember input{display:inline-block;flex:0 0 16px;width:16px;height:16px;padding:0;border:0;margin:0;accent-color:#159c92}
        .auth-submit{width:100%;height:53px;display:flex;align-items:center;justify-content:center;gap:10px;border:0;border-radius:13px;background:linear-gradient(100deg,#137f89,#1cac9d);box-shadow:0 10px 22px #109b9140;color:white;font:inherit;font-weight:750;cursor:pointer;transition:transform .18s,box-shadow .18s}
        .auth-submit:hover{transform:translateY(-2px);box-shadow:0 14px 27px #109b914d}
        .auth-submit svg{width:18px;height:18px}
        .auth-divider{display:flex;align-items:center;gap:12px;margin:25px 0;color:#9aa7b7;font-size:.76rem}
        .auth-divider:before,.auth-divider:after{content:"";height:1px;flex:1;background:#e7edf3}
        .auth-register{margin:0;text-align:center;color:#718096;font-size:.88rem}
        .auth-register a{color:#108c88;text-decoration:none;font-weight:750}
        .auth-register a:hover{text-decoration:underline}
        .auth-security{display:flex;justify-content:center;align-items:center;gap:7px;margin:28px 0 0;color:#9aa7b7;font-size:.75rem}
        .auth-security svg{width:15px;height:15px;color:#23a695}
        @media(max-width:760px){.auth-main{padding:18px}.auth-shell{grid-template-columns:1fr;min-height:0;max-width:490px;border-radius:24px}.auth-visual{display:none}.auth-panel{padding:34px 28px 30px}.auth-mobile-brand{display:inline-flex;margin-bottom:34px;color:#17354c}.auth-mobile-brand .auth-logo{width:38px;height:38px}.auth-mobile-brand .auth-logo svg{width:22px;height:22px}.auth-heading p{margin-bottom:25px}.auth-security{margin-top:24px}}
        @media(max-width:380px){.auth-main{padding:12px}.auth-panel{padding:28px 21px 25px}.auth-options{font-size:.78rem}}
        @media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;transition:none!important}}
    </style>
</head>
<body class="{{ request()->routeIs('login') ? 'auth-screen' : '' }}">
    @unless(request()->routeIs('login'))
        <header class="top">
            <a href="/dashboard">LearnBridge</a>
            <div>
                @auth
                    <span>{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
                    <form style="display:inline" method="post" action="/logout">@csrf <button class="btn secondary" type="submit">Keluar</button></form>
                @else
                    <a href="/login">Masuk</a>
                @endauth
            </div>
        </header>
    @endunless

    <main class="{{ request()->routeIs('login') ? 'auth-main' : 'wrap' }}">
        @if(request()->routeIs('login') && (session('success') || $errors->any()))<div class="auth-alerts">@endif
        @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
        @if($errors->any())
            <div class="card error"><strong>Periksa kembali isian:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @if(request()->routeIs('login') && (session('success') || $errors->any()))</div>@endif
        @yield('content')
    </main>
</body>
</html>
