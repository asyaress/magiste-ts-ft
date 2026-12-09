<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · @yield('title') — S2 Teknik Sipil UNMUL</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon-96x96.png') }}">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;
            font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:#1f2937;
            background:radial-gradient(1200px 600px at 10% -10%,#fff1e6 0,transparent 60%),#f8fafc}
        .box{max-width:520px;width:100%;text-align:center;background:#fff;border-radius:18px;padding:40px 32px;
            box-shadow:0 10px 40px rgba(15,23,42,.08);border-top:5px solid #ff6b00}
        .logo{width:72px;height:72px;object-fit:contain;margin-bottom:12px}
        .code{font-size:64px;font-weight:800;line-height:1;margin:6px 0 4px;
            background:linear-gradient(135deg,#ff6b00,#ff9a4d);-webkit-background-clip:text;background-clip:text;color:transparent}
        h1{font-size:22px;margin:8px 0 10px}
        p{color:#64748b;line-height:1.6;margin:0 0 24px}
        .btns{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
        a.btn{display:inline-block;padding:11px 22px;border-radius:999px;text-decoration:none;font-weight:600;font-size:14px}
        .btn-p{background:#ff6b00;color:#fff}.btn-p:hover{background:#e65f00}
        .btn-g{border:1.5px solid #e2e8f0;color:#334155}.btn-g:hover{border-color:#ff6b00;color:#ff6b00}
    </style>
</head>
<body>
    <div class="box">
        <img class="logo" src="{{ asset('assets/images/logots.jpg') }}" alt="S2 Teknik Sipil UNMUL">
        <div class="code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="btns">
            @section('buttons')
                <a class="btn btn-p" href="{{ url('/') }}">Ke Beranda</a>
                <a class="btn btn-g" href="javascript:history.back()">Kembali</a>
            @show
        </div>
    </div>
</body>
</html>
