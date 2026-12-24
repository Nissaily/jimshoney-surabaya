
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->nama_produk }} | Jimshoney Surabaya</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #402633;
        }

        .navbar {
            background: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 12px #0000000b;
        }

        .logo {
            color: #e74787;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar a.back {
            color: #7a465c;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            margin-bottom: 25px;
            color: #a76a82;
            line-height: 1.8;
        }

        .breadcrumb a {
            color: #d94c83;
            text-decoration: none;
        }

        .detail-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 12px 35px #0000000d;
        }

        .image-area {
            background: #f9dce6;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-area img {
            width: 100%;
            height: 100%;
            min-height: 400px;
            max-height: 580px;
            object-fit: contain;
            background: white;
        }

        .placeholder {
            color: #b45b7c;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
        }

        .detail-info {
            padding: 45px;
        }

        .label {
            color: #d94c83;
            font-weight: bold;
            font-size: 14px;
        }

        h1 {
            font-size: 34px;
            line-height: 1.3;
            margin: 15px 0;
        }

        .price {
            font-size: 30px;
            color: #e74787;
            font-weight: bold;
            margin: 22px 0;
        }

        .stock {
            display: inline-block;
            padding: 10px 15px;
            background: #fff0f5;
            color: #a94b71;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 15px;
        }

        .color-section {
            margin: 25px 0;
        }

        .color-section h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .color-options {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .color-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 12px;
            color: #735b66;
        }

        .color-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .color-dot {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            border: 3px solid white;
            outline: 1px solid #ddd;
            transition: 0.2s;
        }

        .color-option input:checked + .color-dot {
            outline: 3px solid #e74787;
            transform: scale(1.12);
        }

        .color-option input:focus-visible + .color-dot {
            outline: 3px solid #402633;
        }

        .selected-color {
            color: #e74787;
            font-weight: bold;
            margin-top: 14px;
            font-size: 14px;
        }

        .quantity {
            margin: 22px 0;
        }

        .quantity label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .quantity input {
            width: 100px;
            padding: 12px;
            border: 1px solid #e7b8cb;
            border-radius: 9px;
            font-size: 16px;
        }

        .btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 15px;
            margin-top: 12px;
            color: white;
        }

        .btn-cart {
            background: #e74787;
        }

        .btn-cart:hover {
            background: #cf3372;
        }

        .btn-buy {
            background: #16a34a;
        }

        .btn-buy:hover {
            background: #15803d;
        }

        .btn:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .cart-link {
            display: inline-block;
            margin-top: 18px;
            color: #e74787;
            font-weight: bold;
            text-decoration: none;
        }

        .description {
            margin-top: 30px;
            line-height: 1.8;
            color: #735b66;
        }

        .btn-secondary {
            background: #fff0f5;
            color: #d94c83;
            margin-top: 25px;
        }

        .btn-secondary:hover {
            background: #fce1ec;
        }

        .error-message {
            background: #ffe5e5;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #956b7c;
        }

        @media (max-width: 750px) {
            .detail-card {
                grid-template-columns: 1fr;
            }

            .image-area {
                min-height: 300px;
            }

            .image-area img {
                min-height: 300px;
            }

            .detail-info {
                padding: 25px;
            }

            h1 {
                font-size: 27px;
            }

            .price {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

{{-- =====================================================
     PENGATURAN VARIAN PRODUK
===================================================== --}}

@php

    // Mengambil daftar warna dari konfigurasi
    $varianProduk = $varianProduk ?? [];

    // Menentukan warna yang dipilih
    $warnaDipilih = old('warna');

    // Memastikan warna lama masih tersedia
    if (
        empty($varianProduk) ||
        !array_key_exists((string) $warnaDipilih, $varianProduk)
    ) {
        $warnaDipilih = !empty($varianProduk)
            ? array_key_first($varianProduk)
            : 'Default';
    }

    // Menentukan gambar awal
    $gambarAwal = !empty($varianProduk)
        ? $varianProduk[$warnaDipilih]
        : $product->gambar;

    // Kode warna untuk lingkaran pilihan
    $kodeWarna = [
        'Maroon' => '#590b19',
        'Hitam' => '#171313',
        'Cream' => '#e6dfd7',
        'Cokelat Tua' => '#503020',
        'Caramel' => '#b58a60',
        'Cokelat' => '#80502e',
        'Pink' => '#e9a5bb',
        'Putih' => '#ffffff',
        'Silver' => '#c0c0c0',
        'Rose Gold' => '#b76e79',
        'Biru' => '#3976a8',
        'Hijau' => '#43845a',
        'Abu-abu' => '#888888',
    ];

@endphp


{{-- =====================================================
     NAVBAR
===================================================== --}}

<header class="navbar">

    <a href="{{ route('home') }}" class="logo">
        JIMS HONEY
    </a>

    <a href="{{ route('products.index') }}" class="back">
        ← Kembali ke Katalog
    </a>

</header>


{{-- =====================================================
     DETAIL PRODUK
===================================================== --}}

<main class="container">

    {{-- BREADCRUMB --}}

    <div class="breadcrumb">

        <a href="{{ route('home') }}">Beranda</a>

        /

        <a href="{{ route('products.index') }}">Produk</a>

        /

        {{ $product->nama_produk }}

    </div>


    <div class="detail-card">

        {{-- =================================================
             GAMBAR PRODUK
        ================================================== --}}

        <div class="image-area">

            @if ($gambarAwal)

                <img
                    id="gambarProduk"
                    src="{{ asset($gambarAwal) }}"
                    alt="{{ $product->nama_produk }}"
                >

            @else

                <div class="placeholder">
                    🛍️
                    <p>Foto Produk</p>
                </div>

            @endif

        </div>


        {{-- =================================================
             INFORMASI PRODUK
        ================================================== --}}

        <div class="detail-info">

            <span class="label">
                {{ $product->kategori }}
            </span>

            <h1>
                {{ $product->nama_produk }}
            </h1>

            <div class="price">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </div>


            {{-- PESAN ERROR --}}

            @if (session('error'))

                <div class="error-message">
                    {{ session('error') }}
                </div>

            @endif

            @if ($errors->any())

                <div class="error-message">

                    @foreach ($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif


            {{-- =================================================
                 FORM PRODUK
            ================================================== --}}

            <form
                action="{{ route('cart.add', $product->id) }}"
                method="POST"
                id="formProduk"
            >

                @csrf


                {{-- =================================================
                     PILIHAN WARNA SEMUA PRODUK
                ================================================== --}}

                @if (!empty($varianProduk))

                    <div class="color-section">

                        <h3>
                            Pilih Warna {{ $product->nama_produk }}:
                        </h3>

                        <div class="color-options">

                            @foreach ($varianProduk as $warna => $gambar)

                                <label class="color-option">

                                    <input
                                        type="radio"
                                        name="warna"
                                        value="{{ $warna }}"
                                        data-image="{{ asset($gambar) }}"
                                        @checked($warnaDipilih === $warna)
                                        required
                                    >

                                    <span
                                        class="color-dot"
                                        style="background: {{ $kodeWarna[$warna] ?? '#cccccc' }};"
                                    ></span>

                                    <span>
                                        {{ $warna }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                        <div class="selected-color">

                            Warna dipilih:

                            <span id="namaWarna">
                                {{ $warnaDipilih }}
                            </span>

                        </div>

                    </div>

                @else

                    {{-- Produk yang tidak mempunyai varian warna --}}

                    <input
                        type="hidden"
                        name="warna"
                        value="Default"
                    >

                @endif


                {{-- =================================================
                     JUMLAH PEMBELIAN
                ================================================== --}}

                <div class="quantity">

                    <label for="jumlah">
                        Jumlah Pembelian:
                    </label>

                    <input
                        type="number"
                        id="jumlah"
                        name="jumlah"
                        value="{{ old('jumlah', 1) }}"
                        min="1"
                        max="{{ $product->stok }}"
                        required
                        @disabled($product->stok < 1)
                    >

                </div>


                {{-- =================================================
                     TOMBOL TAMBAH KERANJANG
                ================================================== --}}

                <button
                    type="submit"
                    class="btn btn-cart"
                    @disabled($product->stok < 1)
                >

                    🛒 Tambah ke Keranjang

                </button>


                {{-- =================================================
                     TOMBOL BELI SEKARANG
                ================================================== --}}

                <button
                    type="submit"
                    class="btn btn-buy"
                    formaction="{{ route('cart.buyNow', $product->id) }}"
                    formmethod="POST"
                    @disabled($product->stok < 1)
                >

                    ⚡ Beli Sekarang

                </button>

            </form>


            {{-- =================================================
                 LINK KERANJANG
            ================================================== --}}

            <a href="{{ route('cart.index') }}" class="cart-link">

                Lihat Keranjang Belanja →

            </a>


            {{-- =================================================
                 STOK PRODUK
            ================================================== --}}

            <div class="stock">

                @if ($product->stok > 0)

                    ✓ Stok tersedia: {{ $product->stok }}

                @else

                    Stok habis

                @endif

            </div>


            {{-- =================================================
                 DESKRIPSI PRODUK
            ================================================== --}}

            <div class="description">

                <h3>Deskripsi Produk</h3>

                <p>

                    {{ $product->deskripsi ?: 'Produk pilihan Jimshoney Surabaya dengan model menarik untuk melengkapi penampilan sehari-hari.' }}

                </p>

            </div>


            {{-- =================================================
                 TOMBOL KEMBALI
            ================================================== --}}

            <a
                href="{{ route('products.index') }}"
                class="btn btn-cart"
            >

                Lihat Produk Lainnya

            </a>

            <a
                href="{{ route('home') }}"
                class="btn btn-secondary"
            >

                Kembali ke Beranda

            </a>

        </div>

    </div>

</main>


{{-- =====================================================
     FOOTER
===================================================== --}}

<footer>

    &copy; {{ date('Y') }} Jimshoney Surabaya — You Deserve The Best

</footer>


{{-- =====================================================
     JAVASCRIPT PILIHAN WARNA
===================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    // Mengambil semua pilihan warna
    const pilihanWarna = document.querySelectorAll(
        'input[name="warna"][type="radio"]'
    );

    // Mengambil elemen nama warna
    const namaWarna = document.getElementById('namaWarna');

    // Mengambil elemen gambar produk
    const gambarProduk = document.getElementById('gambarProduk');


    // Fungsi mengganti gambar dan nama warna
    function perbaruiWarna(radio) {

        if (!radio) {
            return;
        }

        // Mengubah tulisan warna
        if (namaWarna) {

            namaWarna.textContent = radio.value;

        }

        // Mengubah gambar produk
        if (gambarProduk && radio.dataset.image) {

            gambarProduk.src = radio.dataset.image;

        }

    }


    // Event ketika pelanggan memilih warna
    pilihanWarna.forEach(function (radio) {

        radio.addEventListener('change', function () {

            if (this.checked) {

                perbaruiWarna(this);

            }

        });

    });


    // Menampilkan warna yang sudah terpilih
    const warnaAktif = document.querySelector(
        'input[name="warna"][type="radio"]:checked'
    );

    if (warnaAktif) {

        perbaruiWarna(warnaAktif);

    }

});

</script>

</body>
</html>
