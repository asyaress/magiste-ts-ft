<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk · Admin MTS UNMUL</title>
    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/admin.css') }}?v={{ filemtime(public_path('admin-assets/admin.css')) }}">
    <style>
        body.adm { display: grid; place-items: center; min-height: 100vh; padding: 20px;
            background: radial-gradient(circle at 20% 10%, #fff3ec 0, transparent 40%), radial-gradient(circle at 90% 90%, #eff8ff 0, transparent 40%), var(--bg); }
        .login { width: 100%; max-width: 400px; }
        .login .brand { display: flex; align-items: center; gap: 12px; justify-content: center; margin-bottom: 22px; }
        .login .brand .logo { width: 44px; height: 44px; border-radius: 12px; background: var(--brand); color: #fff; display: grid; place-items: center; font-weight: 800; }
        .login .brand b { display: block; font-size: 16px; } .login .brand small { color: var(--muted); }
        .pw-toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); border: 0; background: none; color: var(--muted); padding: 6px 8px; }
    </style>
</head>

<body class="adm">
    <div class="login">
        <div class="brand">
            <span class="logo">TS</span>
            <span><b>Admin Panel</b><small>Magister Teknik Sipil UNMUL</small></span>
        </div>

        <div class="cardx">
            <div class="cardx-b" style="padding:28px">
                <h1 style="font-size:20px;font-weight:700;margin:0 0 4px">Masuk</h1>
                <p class="text-muted mb-4" style="font-size:14px">Gunakan akun admin untuk mengelola konten website.</p>

                @if(session('status'))
                    <div class="badge-x ok mb-3" style="display:flex;padding:8px 12px;border-radius:8px"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" id="loginForm">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="form-control @error('email') is-invalid @enderror" placeholder="admin@ft.unmul.ac.id">
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div style="position:relative">
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                class="form-control @error('password') is-invalid @enderror" style="padding-right:42px">
                            <button type="button" class="pw-toggle" aria-label="Tampilkan password" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.firstElementChild.className=p.type==='password'?'fas fa-eye':'fas fa-eye-slash'"><i class="fas fa-eye"></i></button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <label class="switch mb-0">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            <span class="track"></span>
                            <span class="txt">Ingat saya</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-brand btn-block" style="padding:10px"><i class="fas fa-sign-in-alt mr-1"></i> Masuk</button>
                </form>
            </div>
        </div>
        <p class="text-center mt-3" style="font-size:13px"><a href="{{ url('/') }}" class="text-muted"><i class="fas fa-arrow-left mr-1"></i> Kembali ke website</a></p>
    </div>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function () {
            var b = this.querySelector('button[type=submit]'); b.disabled = true; b.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memeriksa…';
        });
    </script>
</body>

</html>
