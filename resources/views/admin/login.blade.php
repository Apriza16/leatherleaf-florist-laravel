<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Leatherleaf Florist Ciawigebang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">

    <main class="login-card">
        <div class="login-header">
            <span class="login-brand-mark" aria-hidden="true">LF</span>
            <span class="login-badge">Hak Akses Privat &bull; Admin Florist</span>
            <h1>Leatherleaf Florist</h1>
            <p>Masuk ke panel pengelolaan katalog &amp; pesanan Ciawigebang</p>
        </div>

        @if(session('error'))
            <div class="login-error show" role="alert">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="login-username">Username Admin</label>
                <input type="text" id="login-username" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">
                Masuk ke Dashboard Admin
            </button>
        </form>

        <div class="demo-hint">
            <strong>Akun Demo Presentasi:</strong><br>
            Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>123</code>
        </div>

        <a href="{{ route('portal') }}" class="back-public-link">&larr; Kembali ke Portal Akses</a>
    </main>

</body>
</html>
