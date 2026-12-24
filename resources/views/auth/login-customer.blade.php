
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Selamat Datang Pelanggan | Jimshoney Surabaya</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff5f8, #f9d4e2);
            color: #442332;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .header {
            width: 100%;
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 12px #0000000a;
        }

        .logo {
            color: #d94c83;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .back {
            color: #d94c83;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        /* KONTEN */
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .welcome-box {
            width: 100%;
            max-width: 560px;
            background: white;
            padding: 45px 35px;
            border-radius: 22px;
            text-align: center;
            border: 2px solid #f8c5d8;
            box-shadow: 0 12px 35px #e84f8925;
        }

        .icon {
            width: 90px;
            height: 90px;
            background: #fff0f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            margin: 0 auto 20px;
        }

        .subtitle {
            color: #d94c83;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        h1 {
            color: #442332;
            font-size: 32px;
            margin: 15px 0;
        }

        .description {
            color: #866372;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        /* INFORMASI */
        .info {
            background: #fff1f6;
            border-radius: 12px;
            padding: 18px;
            color: #9b5270;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        /* TOMBOL */
        .btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: #e84f89;
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #c93672;
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: block;
            margin-top: 18px;
            color: #d94c83;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 22px;
            color: #a86a82;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .header {
                padding: 18px;
            }

            .logo {
                font-size: 20px;
            }

            .back {
                font-size: 12px;
            }

            .welcome-box {
                padding: 30px 20px;
            }

            h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <a href="{{ route('home') }}" class="logo">
            JIMS HONEY
        </a>

        <a href="{{ route('pilih-akun') }}" class="back">
            ← Kembali
        </a>

    </header>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="welcome-box">

            <div class="icon">
                🛍️
            </div>

            <p class="subtitle">
                YOU DESERVE THE BEST
            </p>

            <h1>Selamat Datang, Pelanggan!</h1>

            <p class="description">
                Selamat datang di Jimshoney Surabaya.
                Temukan berbagai pilihan tas, dompet,
                jam tangan, dan produk fashion menarik
                untuk melengkapi penampilanmu.
            </p>

            <div class="info">
                Kamu tidak perlu membuat akun atau login.
                Cukup pilih produk favoritmu dan lanjutkan
                proses belanja.
            </div>

            <!-- LANGSUNG KE KATALOG -->
            <a href="{{ route('products.index') }}" class="btn">
                🛒 Mulai Belanja Sekarang
            </a>

            <a href="{{ route('pilih-akun') }}" class="btn-secondary">
                ← Kembali ke Pilihan Akun
            </a>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} Jimshoney Surabaya.
        You Deserve The Best.
    </footer>

</body>
</html>
