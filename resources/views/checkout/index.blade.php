
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | Jimshoney Surabaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #402633;
        }

        /* NAVBAR */
        .navbar {
            background: #e94e88;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 25px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* CONTAINER */
        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .breadcrumb a {
            color: #e94e88;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb strong {
            color: #402633;
        }

        .page-title {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #806775;
            margin-bottom: 30px;
        }

        /* LAYOUT */
        .checkout-layout {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px #00000008;
            margin-bottom: 25px;
        }

        .card h2 {
            color: #e94e88;
            font-size: 23px;
            margin-bottom: 25px;
        }

        /* RINGKASAN */
        .product-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #f7dce6;
        }

        .product-name {
            font-weight: bold;
        }

        .product-color {
            display: inline-block;
            margin-top: 7px;
            padding: 5px 10px;
            background: #fff0f5;
            color: #d93675;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .product-detail {
            color: #987888;
            font-size: 13px;
            margin-top: 7px;
        }

        .product-price {
            font-weight: bold;
            white-space: nowrap;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #f7dce6;
            font-size: 20px;
            font-weight: bold;
        }

        .total-price {
            color: #e94e88;
            font-size: 25px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px;
            border: 1px solid #f0bfd0;
            border-radius: 10px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            outline: none;
            background: white;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #e94e88;
            box-shadow: 0 0 0 3px #e94e8815;
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 7px;
        }

        /* BUTTON */
        .btn-checkout {
            display: block;
            width: 100%;
            padding: 17px;
            background: #e94e88;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-checkout:hover {
            background: #d93675;
            transform: translateY(-2px);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 14px;
            background: #fff0f5;
            color: #e94e88;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-back:hover {
            background: #fce0ea;
        }

        .secure-info {
            margin-top: 20px;
            padding: 15px;
            background: #fff5f8;
            border-radius: 10px;
            color: #906b7b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            background: white;
            text-align: center;
            padding: 25px;
            color: #987888;
            margin-top: 50px;
        }

        /* RESPONSIVE */
        @media(max-width: 800px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 18px 5%;
            }

            .navbar h2 {
                font-size: 19px;
            }

            .page-title {
                font-size: 26px;
            }

            .card {
                padding: 22px;
            }
        }

        @media(max-width: 450px) {
            .product-item {
                font-size: 13px;
            }

            .total {
                font-size: 16px;
            }

            .total-price {
                font-size: 20px;
            }

            .navbar {
                gap: 12px;
            }

            .navbar a {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | MENENTUKAN ASAL CHECKOUT
    |--------------------------------------------------------------------------
    */

    $checkoutDariBeli = session('checkout_source') === 'buy_now'
        && count($cart) === 1;

    $produkCheckout = $checkoutDariBeli
        ? array_values($cart)[0]
        : null;
@endphp

<!-- NAVBAR -->
<header class="navbar">

    <h2>JIMS HONEY | CHECKOUT</h2>

    @if($checkoutDariBeli && $produkCheckout)
        <a href="{{ route('products.show', $produkCheckout['id']) }}">
            ← Kembali ke Produk
        </a>
    @else
        <a href="{{ route('cart.index') }}">
            ← Kembali ke Keranjang
        </a>
    @endif

</header>

<main class="container">

    <!-- BREADCRUMB -->
    <div class="breadcrumb">

        <a href="{{ route('home') }}">Beranda</a>

        <span>/</span>

        @if($checkoutDariBeli && $produkCheckout)

            <a href="{{ route('products.index') }}">Produk</a>

            <span>/</span>

            <a href="{{ route('products.show', $produkCheckout['id']) }}">
                {{ $produkCheckout['nama_produk'] }}
            </a>

        @else

            <a href="{{ route('cart.index') }}">Keranjang</a>

        @endif

        <span>/</span>

        <strong>Checkout</strong>

    </div>

    <h1 class="page-title">Checkout Pesanan</h1>

    <p class="subtitle">
        Lengkapi informasi pengiriman untuk menyelesaikan pesanan Anda.
    </p>

    <!-- PESAN ERROR -->
    @if(session('error'))
        <div style="background:#ffe1e1;color:#b42318;padding:15px;border-radius:10px;margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#ffe1e1;color:#b42318;padding:15px;border-radius:10px;margin-bottom:20px;">
            <strong>Periksa kembali data Anda:</strong>

            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-layout">

        <!-- KOLOM KIRI -->
        <div>

            <!-- RINGKASAN PESANAN -->
            <section class="card">

                <h2>🛍️ Ringkasan Pesanan</h2>

                @forelse($cart as $item)

                    <div class="product-item">

                        <div>

                            <div class="product-name">
                                {{ $item['nama_produk'] }}

                                @if(!empty($item['warna']) && $item['warna'] !== 'Default')
                                    - {{ $item['warna'] }}
                                @endif
                            </div>

                            @if(!empty($item['warna']) && $item['warna'] !== 'Default')
                                <div class="product-color">
                                    Warna: {{ $item['warna'] }}
                                </div>
                            @endif

                            <div class="product-detail">
                                Jumlah: {{ $item['jumlah'] }} produk
                            </div>

                        </div>

                        <div class="product-price">
                            Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                        </div>

                    </div>

                @empty

                    <p>Keranjang masih kosong.</p>

                @endforelse

                <div class="total">

                    <span>Total Pembayaran</span>

                    <span class="total-price">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>

                </div>

            </section>

            <div class="secure-info">

                🔒 <strong>Informasi Pembelian</strong>

                <p>
                    Pastikan nama, nomor WhatsApp, dan alamat
                    pengiriman sudah benar sebelum membuat pesanan.
                </p>

            </div>

        </div>

        <!-- KOLOM KANAN -->
        <div>

            <section class="card">

                <h2>👤 Informasi Pelanggan</h2>

                <form action="{{ route('checkout.store') }}" method="POST">

                    @csrf

                    <div class="form-group">

                        <label for="nama_pelanggan">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('nama_pelanggan') }}"
                            maxlength="100"
                            required
                        >

                        @error('nama_pelanggan')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label for="no_hp">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="tel"
                            id="no_hp"
                            name="no_hp"
                            placeholder="Contoh: 081234567890"
                            value="{{ old('no_hp') }}"
                            maxlength="20"
                            required
                        >

                        @error('no_hp')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label for="alamat">
                            Alamat Lengkap
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            placeholder="Masukkan alamat lengkap pengiriman"
                            maxlength="1000"
                            required
                        >{{ old('alamat') }}</textarea>

                        @error('alamat')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label for="metode_pembayaran">
                            Metode Pembayaran
                        </label>

                        <select
                            id="metode_pembayaran"
                            name="metode_pembayaran"
                            required
                        >

                            <option value="">
                                Pilih Metode Pembayaran
                            </option>

                            <option
                                value="QRIS"
                                {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}
                            >
                                QRIS
                            </option>

                            <option
                                value="Transfer Bank"
                                {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}
                            >
                                Transfer Bank
                            </option>

                        </select>

                        @error('metode_pembayaran')
                            <div class="error">{{ $message }}</div>
                        @enderror

                    </div>

                    <button type="submit" class="btn-checkout">
                        ✓ Buat Pesanan Sekarang
                    </button>

                </form>

                @if($checkoutDariBeli && $produkCheckout)
                    <a
                        href="{{ route('products.show', $produkCheckout['id']) }}"
                        class="btn-back"
                    >
                        ← Kembali ke Produk
                    </a>
                @else
                    <a href="{{ route('cart.index') }}" class="btn-back">
                        ← Kembali ke Keranjang
                    </a>
                @endif

            </section>

        </div>

    </div>

</main>

<footer>
    &copy; {{ date('Y') }} Jimshoney Surabaya.
    You Deserve The Best.
</footer>

</body>
</html>
