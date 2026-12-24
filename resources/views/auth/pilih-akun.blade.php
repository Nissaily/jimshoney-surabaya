
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilih Akun | Jimshoney Surabaya</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #fff1f5;
            color: #421c2a;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .header {
            background: #ffffff;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 12px #0000000a;
        }

        .logo {
            color: #d94179;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .back {
            color: #d94179;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        .back:hover {
            color: #a92b5b;
        }

        /* KONTEN UTAMA */
        .container {
            width: 100%;
            max-width: 1150px;
            margin: 0 auto;
            padding: 55px 24px;
            flex: 1;
        }

        .heading {
            text-align: center;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 48px;
            font-weight: 500;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #e9578c;
            font-size: 20px;
            margin: 0;
        }

        .description {
            text-align: center;
            color: #946478;
            margin-top: 18px;
            font-size: 15px;
            line-height: 1.7;
        }

        /* KATEGORI */
        .kategori-title {
            font-size: 19px;
            font-weight: 500;
            margin: 42px 0 18px;
        }

        .kategori {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 42px;
        }

        .kategori a {
            background: #f5a3bf;
            color: #8d2850;
            text-align: center;
            padding: 18px 10px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .kategori a:hover {
            background: #e9578c;
            color: white;
            transform: translateY(-3px);
        }

        /* PILIHAN AKUN */
        .pilihan {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px;
        }

        .card {
            background: white;
            border: 2px solid #f6a1bf;
            border-radius: 20px;
            padding: 40px;
            min-height: 350px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 25px #e9578c12;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #e9578c;
            box-shadow: 0 12px 30px #e9578c20;
        }

        .card-icon {
            width: 70px;
            height: 70px;
            background: #fff0f6;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 29px;
            font-weight: 500;
            margin: 10px 0;
        }

        .card p {
            color: #b6537a;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 25px;
        }

        /* TOMBOL */
        .btn {
            display: block;
            background: #e9578c;
            color: white;
            text-align: center;
            padding: 17px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            margin-top: auto;
            transition: 0.3s;
        }

        .btn:hover {
            background: #d83d77;
        }

        .btn-admin {
            background: #9c3d65;
        }

        .btn-admin:hover {
            background: #7b294e;
        }

        /* INFORMASI */
        .info {
            margin-top: 30px;
            background: #ffe5ef;
            border: 1px solid #f7bed3;
            border-radius: 12px;
            padding: 18px 22px;
            text-align: center;
            color: #97516f;
            font-size: 14px;
            line-height: 1.7;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #a66d83;
            padding: 25px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .pilihan {
                gap: 18px;
            }

            .card {
                padding: 28px;
            }

            .card h2 {
                font-size: 24px;
            }
        }

        @media (max-width: 700px) {
            .header {
                padding: 18px;
            }

            .logo {
                font-size: 20px;
            }

            .back {
                font-size: 12px;
            }

            .container {
                padding: 35px 18px;
            }

            h1 {
                font-size: 36px;
            }

            .kategori {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-bottom: 30px;
            }

            .kategori a {
                padding: 16px 8px;
                font-size: 14px;
            }

            .pilihan {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .card {
                padding: 30px;
                min-height: 300px;
            }

            .card h2 {
                font-size: 25px;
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

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke Beranda
        </a>

    </header>

    <!-- KONTEN UTAMA -->
    <main class="container">

        <!-- JUDUL -->
        <div class="heading">

            <h1>Jims Honey</h1>

            <p class="subtitle">
                You Deserve The Best
            </p>

        </div>

        <p class="description">
            Selamat datang di Jimshoney Surabaya.
            Temukan koleksi fashion favoritmu dan
            pilih cara untuk melanjutkan.
        </p>

        <!-- KATEGORI PRODUK -->
        <h2 class="kategori-title">
            Belanja per Kategori
        </h2>

        <div class="kategori">

            <a href="{{ route('products.index', ['kategori' => 'Tas']) }}#produk">
                👜 Tas
            </a>

            <a href="{{ route('products.index', ['kategori' => 'Dompet']) }}#produk">
                👛 Dompet
            </a>

            <a href="{{ route('products.index', ['kategori' => 'Jam Tangan']) }}#produk">
                ⌚ Jam Tangan
            </a>

            <a href="{{ route('products.index', ['kategori' => 'Fashion']) }}#produk">
                👗 Fashion
            </a>

        </div>

        <!-- PILIHAN AKUN -->
        <div class="pilihan">

            <!-- PELANGGAN -->
            <div class="card">

                <div class="card-icon">
                    🛍️
                </div>

                <h2>Saya Pelanggan</h2>

                <p>
                    Jelajahi koleksi tas, dompet, jam tangan,
                    dan fashion Jimshoney Surabaya.

                    Pilih produk favoritmu dan lanjutkan
                    proses belanja tanpa harus membuat akun
                    atau memasukkan password.
                </p>

                <a
                    href="{{ route('products.index') }}"
                    class="btn"
                >
                    Mulai Belanja
                </a>

            </div>

            <!-- ADMIN -->
            <div class="card">

                <div class="card-icon">
                    🔐
                </div>

                <h2>Saya Admin Toko</h2>

                <p>
                    Masuk ke sistem pengelolaan Jimshoney
                    Surabaya untuk melihat dashboard,
                    mengatur produk, kategori, stok,
                    pesanan, pembayaran, pelanggan,
                    dan laporan penjualan.
                </p>

                <a
                    href="{{ route('login.admin') }}"
                    class="btn btn-admin"
                >
                    Masuk ke Panel Admin
                </a>

            </div>

        </div>

        <!-- INFORMASI -->
        <div class="info">
            🛍️ Pelanggan dapat melihat katalog produk tanpa login.
            Akses dashboard pengelolaan toko hanya tersedia
            untuk Admin Jimshoney Surabaya.
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} Jimshoney Surabaya.
        You Deserve The Best.
    </footer>

</body>
</html>
