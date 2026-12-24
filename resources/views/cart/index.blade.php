
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | Jimshoney Surabaya</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff3f7;
            color: #442638;
        }

        header {
            background: #e95488;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        header h2 {
            margin: 0;
            font-size: 24px;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 20px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #a25f7b;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(233, 84, 136, 0.06);
        }

        .item {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 22px 0;
            border-bottom: 1px solid #f6dce6;
            flex-wrap: wrap;
        }

        .item:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 12px;
            background: #fff3f7;
        }

        .info {
            flex: 1;
            min-width: 180px;
        }

        .info h3 {
            margin: 0 0 10px;
            font-size: 19px;
        }

        .price {
            color: #e95488;
            font-weight: bold;
        }

        .product-color {
            display: inline-block;
            margin: 2px 0 8px;
            padding: 6px 11px;
            border-radius: 20px;
            background: #fff0f5;
            color: #d93675;
            font-size: 12px;
            font-weight: bold;
        }

        .subtotal {
            font-size: 14px;
            margin-top: 12px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .actions form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        input[type="number"] {
            width: 70px;
            padding: 11px;
            border: 1px solid #efb6ca;
            border-radius: 8px;
            font-size: 15px;
        }

        button,
        .btn {
            display: inline-block;
            background: #e95488;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 9px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        button:hover,
        .btn:hover {
            background: #d83b73;
        }

        .delete {
            background: #e43d5a;
        }

        .delete:hover {
            background: #c82342;
        }

        .summary {
            text-align: right;
        }

        .summary h2 {
            color: #e95488;
            font-size: 30px;
            margin: 12px 0 24px;
        }

        .checkout-btn {
            background: #e95488;
            font-size: 16px;
            padding: 15px 28px;
        }

        .secondary-btn {
            background: #a85c85;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            font-size: 65px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #ffe3e8;
            color: #ad2447;
        }

        .alert-success {
            background: #e2f7e9;
            color: #247944;
        }

        .error-list {
            margin: 0;
            padding-left: 20px;
        }

        @media (max-width: 650px) {
            header h2 {
                font-size: 20px;
            }

            h1 {
                font-size: 26px;
            }

            .item {
                align-items: flex-start;
            }

            .product-image {
                width: 90px;
                height: 90px;
            }

            .actions {
                width: 100%;
            }

            .summary {
                text-align: left;
            }

            .checkout-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>JIMS HONEY | KERANJANG</h2>

    <a href="{{ route('products.index') }}">
        ← Kembali Belanja
    </a>
</header>

<main class="container">

    <h1>🛒 Keranjang Belanja</h1>

    <p class="subtitle">
        Periksa produk pilihanmu sebelum melanjutkan pembayaran.
    </p>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Error validasi --}}
    @if($errors->any())
        <div class="alert alert-error">
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(empty($cart))

        {{-- Keranjang kosong --}}
        <div class="card empty">

            <div class="empty-icon">🛍️</div>

            <h2>Keranjang Masih Kosong</h2>

            <p>
                Belum ada produk di keranjangmu.
                Yuk, pilih produk Jimshoney favoritmu!
            </p>

            <a href="{{ route('products.index') }}" class="btn">
                Belanja Sekarang
            </a>

        </div>

    @else

        {{-- Daftar produk keranjang --}}
        <div class="card">

            @foreach($cart as $id => $item)

                <div class="item">

                    {{-- Gambar produk --}}
                    @if(!empty($item['gambar']))

                        @php
                            $gambar = $item['gambar'];

                            if (
                                !str_starts_with($gambar, 'http') &&
                                !str_starts_with($gambar, '/')
                            ) {
                                $gambar = asset($gambar);
                            }
                        @endphp

                        <img
                            src="{{ $gambar }}"
                            alt="{{ $item['nama_produk'] }}"
                            class="product-image"
                        >

                    @else

                        <div class="empty-icon">👜</div>

                    @endif

                    {{-- Informasi produk --}}
                    <div class="info">

                        <h3>
                            {{ $item['nama_produk'] }}@if(!empty($item['warna'])) - {{ $item['warna'] }}@endif
                        </h3>

                        <div class="product-color">
                            Warna: {{ $item['warna'] ?? 'Default' }}
                        </div>

                        <p class="price">
                            Rp {{ number_format(
                                $item['harga'],
                                0,
                                ',',
                                '.'
                            ) }}
                        </p>

                        <p class="subtotal">
                            Subtotal:
                            <strong>
                                Rp {{ number_format(
                                    $item['harga'] * $item['jumlah'],
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </strong>
                        </p>

                    </div>

                    {{-- Tombol update dan hapus --}}
                    <div class="actions">

                        <form
                            action="{{ route('cart.update', $id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="number"
                                name="jumlah"
                                value="{{ $item['jumlah'] }}"
                                min="1"
                                required
                            >

                            <button type="submit">
                                Update
                            </button>

                        </form>

                        <form
                            action="{{ route('cart.remove', $id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="delete"
                            >
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- Ringkasan total belanja --}}
        <div class="card summary">

            <h3>Ringkasan Belanja</h3>

            <p>Total Belanja</p>

            <h2>
                Rp {{ number_format($total, 0, ',', '.') }}
            </h2>

            <a
                href="{{ route('products.index') }}"
                class="btn secondary-btn"
            >
                + Tambah Produk
            </a>

            <a
                href="{{ route('checkout.index') }}"
                class="btn checkout-btn"
            >
                Checkout Sekarang →
            </a>

        </div>

    @endif

</main>

</body>
</html>
