<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke Panel Admin Sistem Pengarsipan Surat Elektronik Desa Digital">
    <title>Login — Desa Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="login-page">
    {{-- Dekorasi --}}
    <div class="login-deco login-deco-1"></div>
    <div class="login-deco login-deco-2"></div>
    <div class="login-deco login-deco-3"></div>

    {{-- Brand --}}
    <div class="login-brand">
        <div class="brand-logo">🏛</div>
        <h1>Desa Digital</h1>
        <p>Sistem Pengarsipan Surat Elektronik<br>Terpadu Pemerintahan Desa</p>
    </div>

    {{-- Card Login --}}
    <div class="login-card">
        <h2>Masuk ke Panel Admin</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <span>❌</span> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">ID Pengguna / Email</label>
                <div class="input-with-icon">
                    <span class="input-icon">👤</span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="admin.desa@id"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">
                    Kata Sandi
                    <a href="#" class="forgot-link">Lupa sandi?</a>
                </label>
                <div class="input-with-icon">
                    <span class="input-icon">🔒</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="toggle-pass" id="togglePass">👁</button>
                </div>
            </div>

            <div class="check-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Tetap masuk selama 30 hari</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:14px;">
                Masuk Sekarang →
            </button>
        </form>

        <div class="login-divider">ATAU</div>

        <button class="btn-sso" type="button">
            🔑 Masuk via Single Sign-On (SSO)
        </button>
    </div>

    <div class="login-footer">
        © 2024 Dinas Komunikasi dan Informatika – Desa Digital<br>
        <a href="#">Panduan Pengguna</a> &bull;
        <a href="#">Kebijakan Privasi</a> &bull;
        <a href="#">Bantuan</a>
    </div>
</div>

<script>
document.getElementById('togglePass').addEventListener('click', function() {
    const pw = document.getElementById('password');
    if (pw.type === 'password') {
        pw.type = 'text';
        this.textContent = '🙈';
    } else {
        pw.type = 'password';
        this.textContent = '👁';
    }
});
</script>
</body>
</html>
