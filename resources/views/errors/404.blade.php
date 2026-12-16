
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>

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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .error-container {
            background: #ffffff;
            max-width: 550px;
            width: 100%;
            padding: 45px 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .error-code {
            font-size: 90px;
            font-weight: bold;
            color: #233f70;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 15px;
        }

        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #233f70;
            color: white;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .btn:hover {
            background: #182e54;
        }
    </style>
</head>
<body>

    <div class="error-container">
        <div class="error-code">404</div>

        <h1>Halaman Tidak Ditemukan</h1>

        <p>
            Maaf, agenda atau halaman yang kamu cari
            tidak tersedia atau mungkin sudah tidak ada.
        </p>

        <a href="{{ route('agenda.index') }}" class="btn">
            Kembali ke Daftar Agenda
        </a>
    </div>

</body>
</html>
