
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Agenda UKM')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #20242c;
        }

        header {
            background: #233f70;
            color: white;
            padding: 20px 7%;
        }

        header h2 {
            margin-bottom: 6px;
        }

        nav {
            background: white;
            padding: 15px 7%;
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #d6dce5;
        }

        nav a {
            text-decoration: none;
            color: #233f70;
            font-weight: bold;
        }

        nav a:hover {
            color: #6489bd;
        }

        main {
            width: 86%;
            max-width: 1200px;
            margin: 35px auto;
            min-height: 400px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            color: #233f70;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #233f70;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #36588d;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #565e64;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .success {
            background: #e1f3e6;
            color: #246b39;
            border: 1px solid #b8dfc2;
        }

        .error {
            background: #fde8e8;
            color: #a52a2a;
            border: 1px solid #f5c2c2;
        }

        .alert ul {
            margin: 8px 0 0 20px;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #666;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <header>
        <h2>Sistem Agenda Kegiatan UKM Kreatif</h2>
        <p>Pengelolaan Agenda dan Kegiatan Organisasi</p>
    </header>

    <nav>
        <a href="{{ route('agenda.beranda') }}">Beranda</a>
        <a href="{{ route('agenda.index') }}">Daftar Agenda</a>
        <a href="{{ route('agenda.create') }}">Tambah Agenda</a>
    </nav>

    <main>

        {{-- Notifikasi berhasil --}}
        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi gagal --}}
        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        <p>&copy; 2026 Sistem Agenda Kegiatan UKM Kreatif</p>
        <p>Teknik Informatika</p>
    </footer>

</body>
</html>
