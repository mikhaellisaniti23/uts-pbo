<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Buku Keuangan')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f8; color: #333; }
        header { background: #2c3e50; color: #fff; padding: 16px 24px; }
        header h1 { margin: 0; font-size: 22px; }
        nav { background: #34495e; padding: 10px 24px; }
        nav a { color: #fff; text-decoration: none; margin-right: 16px; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1000px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 6px; }
        footer { text-align: center; padding: 16px; color: #777; font-size: 14px; }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #ecf0f1; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-info { background: #d1ecf1; color: #0c5460; }
        .btn { display: inline-block; padding: 6px 12px; border: none; border-radius: 4px; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2980b9; }
        .btn-info { background: #16a085; }
        .btn-warning { background: #e67e22; }
        .btn-danger { background: #c0392b; }
        .btn-secondary { background: #7f8c8d; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 4px; font-weight: bold; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .form-group input[readonly] { background: #eee; }
        .error-text { color: #c0392b; font-size: 13px; }
        .inline { display: inline; }
    </style>
</head>
<body>
    <header>
        <h1>Buku Keuangan</h1>
    </header>

    <nav>
        <a href="{{ route('keuangan.index') }}">Daftar Keuangan</a>
        <a href="{{ route('keuangan.create') }}">Tambah Keuangan</a>
    </nav>

    <main>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} Buku Keuangan
    </footer>
</body>
</html>
