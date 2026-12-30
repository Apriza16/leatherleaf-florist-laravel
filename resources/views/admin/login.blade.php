<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Leatherleaf Florist Ciawigebang</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">

    <main class="login-card">
        <div class="login-header">
            <span class="login-badge">HAK AKSES PRIVAT &bull; ADMIN FLORIST</span>
            <h1>Leatherleaf Florist</h1>
            <p>Masuk ke panel pengelolaan katalog &amp; pesanan Ciawigebang</p>
        </div>

        @if(session('error'))
            <div class="login-error show">{{ session('error') }}</div>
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
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px;">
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