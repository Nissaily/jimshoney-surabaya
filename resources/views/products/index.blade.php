
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jimshoney Surabaya | You Deserve The Best</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff3f6;
            color: #43212f;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            padding: 19px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 12px #0000000a;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #d94179;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 23px;
        }

        .nav-links a {
            text-decoration: none;
            color: #623447;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #e65389;
        }

        .login-btn {
            background: #e65389;
            color: white !important;
            padding: 11px 17px;
            border-radius: 9px;
        }

        /* HERO */
        .hero {
            background: #e95488;
            color: white;
            min-height: 275px;
            padding: 45px 7%;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 55px);
            font-weight: 400;
            margin: 0 0 8px;
        }

        .hero p {
            font-size: 15px;
            margin: 0;
        }

        .hero-btn {
            display: inline-block;
            background: #d2a13c;
            color: white;
            text-decoration: none;
            border-radius: 35px;
            padding: 16px 35px;
            margin-top: 55px;
            min-width: 215px;
            text-align: center;
            font-size: 14px;
        }

        .hero-btn:hover {
            background: #b98b2c;
        }

        /* SECTION */
        .section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 38px 7%;
            scroll-margin-top: 90px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 400;
            margin: 0 0 28px;
        }

        /* KATEGORI */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        .category-card {
            height: 155px;
            position: relative;
            overflow: hidden;
            border-radius: 13px;
            text-decoration: none;
            background: #f4c9d8;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .category-card:hover img {
            transform: scale(1.07);
        }

        .category-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #00000008,
                #00000035
            );
        }

        .category-name {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #e93377;
            font-size: 16px;
            font-weight: bold;
            text-shadow: 0 1px 5px #ffffffc9;
        }

        .category-count {
            font-size: 13px;
        }

        /* PRODUK */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border: 1px solid #f8c9d9;
            border-radius: 13px;
            overflow: hidden;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px #e954881a;
        }

        .product-image {
            display: block;
            height: 220px;
            background: #fbe3ec;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 18px;
        }

        .product-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 10px;
        }

        .product-category {
            color: #a66c81;
            font-size: 13px;
        }

        .price {
            color: #d94179;
            font-weight: bold;
            font-size: 17px;
            margin: 10px 0;
        }

        .stock {
            color: #846071;
            font-size: 13px;
        }

        .detail-btn {
            display: block;
            background: #e95488;
            color: white;
            text-decoration: none;
            text-align: center;
            padding: 13px;
            border-radius: 9px;
            margin-top: 15px;
            font-size: 14px;
        }

        .detail-btn:hover {
            background: #ca3971;
        }

        .empty {
            grid-column: 1 / -1;
            padding: 40px;
            text-align: center;
            background: white;
            border-radius: 12px;
            color: #94677b;
        }

        .filter-info {
            margin-bottom: 20px;
            color: #936477;
            font-size: 14px;
        }

        .filter-info a {
            color: #d94179;
            font-weight: bold;
        }

        /* TOMBOL LIHAT SEMUA */
        .see-all {
            text-align: center;
            margin-top: 35px;
        }

        .see-all a {
            display: inline-block;
            background: white;
            color: #d94179;
            border: 1px solid #e95488;
            border-radius: 25px;
            padding: 13px 35px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .see-all a:hover {
            background: #e95488;
            color: white;
        }

        /* TENTANG */
        .about {
            text-align: center;
            background: #ffe5ee;
            padding: 45px 20px;
            margin-top: 30px;
        }

        .about h2 {
            font-weight: 400;
        }

        .about p {
            max-width: 700px;
            margin: 15px auto;
            color: #865c6f;
            line-height: 1.8;
        }

        /* FOOTER */
        .footer {
            background: #7c2d50;
            color: #ffe2ed;
            padding: 30px;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 950px) {
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 17px;
                flex-direction: column;
            }

            .nav-links {
                justify-content: center;
                gap: 13px;
            }

            .hero {
                padding: 40px 22px;
            }

            .hero-btn {
                margin-top: 35px;
            }

            .section {
                padding: 30px 18px;
            }

            .category-grid {
                gap: 12px;
            }

            .category-card {
                height: 130px;
            }

            .category-name {
                font-size: 13px;
            }

            .product-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ route('home') }}" class="logo">
            JIMS HONEY
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('products.index') }}#kategori">Kategori</a>
            <a href="{{ route('products.index') }}#produk">Produk</a>
            <a href="{{ route('home') }}#tentang">Tentang Kami</a>

            <a href="{{ route('pilih-akun') }}" class="login-btn">
                Pilih Akun
            </a>

            <a href="{{ route('cart.index') }}">
                🛒 Keranjang ({{ count(session('cart', [])) }})
            </a>
        </nav>

    </header>

    <!-- HERO -->
    <section class="hero">

        <h1>You Deserve The Best</h1>

        <p>
            Tas, dompet, aksesoris elegan untuk menemani langkahmu
        </p>

        <a href="#produk" class="hero-btn">
            Belanja Sekarang
        </a>

    </section>

    <!-- KATEGORI -->
    <section class="section" id="kategori">

        <h2 class="section-title">
            Belanja per Kategori
        </h2>

        <div class="category-grid">

            <a href="{{ route('products.index', ['kategori' => 'Tas']) }}#produk"
               class="category-card">

                <img src="{{ asset('images/products/tas.jpg') }}"
                     alt="Kategori Tas">

                <div class="category-overlay"></div>

                <span class="category-name">
                    Tas ({{ $jumlahKategori['Tas'] ?? 0 }})
                </span>

            </a>

            <a href="{{ route('products.index', ['kategori' => 'Dompet']) }}#produk"
               class="category-card">

                <img src="{{ asset('images/products/dompet.jpg') }}"
                     alt="Kategori Dompet">

                <div class="category-overlay"></div>

                <span class="category-name">
                    Dompet ({{ $jumlahKategori['Dompet'] ?? 0 }})
                </span>

            </a>

            <a href="{{ route('products.index', ['kategori' => 'Jam Tangan']) }}#produk"
               class="category-card">

                <img src="{{ asset('images/products/jam-tangan.jpeg') }}"
                     alt="Kategori Jam Tangan">

                <div class="category-overlay"></div>

                <span class="category-name">
                    Jam Tangan ({{ $jumlahKategori['Jam Tangan'] ?? 0 }})
                </span>

            </a>

            <a href="{{ route('products.index', ['kategori' => 'Fashion']) }}#produk"
               class="category-card">

                <img src="{{ asset('images/products/tas.jpg') }}"
                     alt="Kategori Fashion">

                <div class="category-overlay"></div>

                <span class="category-name">
                    Fashion ({{ $jumlahKategori['Fashion'] ?? 0 }})
                </span>

            </a>

        </div>

    </section>

    <!-- PRODUK -->
    <section class="section" id="produk">

        <h2 class="section-title">
            {{ $kategori ? 'Produk ' . $kategori : (request()->routeIs('home') ? 'Produk Terbaru' : 'Semua Produk') }}
        </h2>

        @if ($kategori)
            <p class="filter-info">
                Menampilkan kategori {{ $kategori }}.

                <a href="{{ route('products.index') }}#produk">
                    Lihat semua produk
                </a>
            </p>
        @endif

        <div class="product-grid">

            @php
                // Batasi 3 produk hanya pada halaman beranda.
                // Halaman kategori dan katalog menampilkan semua produk.
                $daftarProduk = request()->routeIs('home')
                    ? $products->take(3)
                    : $products;
            @endphp

            @forelse ($daftarProduk as $product)

                @php
                    $gambarDefault = match (strtolower($product->kategori ?? '')) {
                        'tas' => 'tas.jpg',
                        'dompet' => 'dompet.jpg',
                        'jam tangan' => 'jam-tangan.jpeg',
                        default => 'tas.jpg',
                    };

                    $gambarProduk = $product->gambar
                        ? asset(ltrim($product->gambar, '/'))
                        : asset('images/products/' . $gambarDefault);
                @endphp

                <article class="product-card">

                    <a href="{{ route('products.show', $product->id) }}"
                       class="product-image">

                        <img src="{{ $gambarProduk }}"
                             alt="{{ $product->nama_produk }}"
                             onerror="this.src='{{ asset('images/products/' . $gambarDefault) }}'">

                    </a>

                    <div class="product-info">

                        <h3 class="product-name">
                            {{ $product->nama_produk }}
                        </h3>

                        <div class="product-category">
                            {{ $product->kategori }}
                        </div>

                        <p class="price">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>

                        <p class="stock">
                            Stok: {{ $product->stok }}
                        </p>

                        <a href="{{ route('products.show', $product->id) }}"
                           class="detail-btn">
                            Lihat Detail Produk
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty">
                    Belum ada produk pada kategori ini.
                </div>

            @endforelse

        </div>

        <!-- TOMBOL LIHAT SEMUA PRODUK -->
        @if (request()->routeIs('home') && $products->count() > 3)

            <div class="see-all">

                <a href="{{ route('products.index') }}#produk">
                    Lihat Semua Produk →
                </a>

            </div>

        @endif

    </section>

    <!-- TENTANG KAMI -->
    <section class="about" id="tentang">

        <h2>Tentang Jimshoney Surabaya</h2>

        <p>
            Jimshoney Surabaya menghadirkan pilihan tas,
            dompet, jam tangan, dan produk fashion
            untuk melengkapi gaya sehari-hari.
        </p>

    </section>

    <!-- FOOTER -->
    <footer class="footer">

        &copy; {{ date('Y') }} Jimshoney Surabaya.
        You Deserve The Best.

    </footer>

</body>
</html>
