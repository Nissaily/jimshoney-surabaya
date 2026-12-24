
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Jimshoney Surabaya</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff3f7;
            color: #4d2b3c;
        }

        /* NAVBAR */
        .navbar {
            background: #e95488;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            margin: 0;
        }

        .logout {
            background: white;
            color: #d83d77;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        /* CONTAINER */
        .container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 20px;
        }

        /* WELCOME */
        .welcome {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #e95488;
            margin-top: 0;
        }

        /* SECTION */
        .section-title {
            color: #e95488;
            margin: 30px 0 15px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(200px, 1fr)
            );
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border-left: 5px solid #e95488;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-card h3 {
            color: #a16c83;
            font-size: 14px;
            margin-top: 0;
        }

        .stat-card strong {
            font-size: 27px;
            color: #e95488;
        }

        .stat-card small {
            display: block;
            color: #999;
            margin-top: 8px;
        }

        /* OMZET */
        .omzet-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            border-left: 5px solid #e95488;
            margin-bottom: 25px;
        }

        .omzet-card h3 {
            color: #a16c83;
            margin-top: 0;
        }

        .omzet-card strong {
            color: #009b61;
            font-size: 30px;
        }

        /* MENU */
        .menu {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #e95488;
            color: white;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 9px;
            margin: 10px 8px 0 0;
            transition: 0.2s;
        }

        .btn:hover {
            background: #ca3670;
        }

        /* GRAFIK */
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .chart-container h2 {
            color: #e95488;
            margin-top: 0;
        }

        .chart-box {
            position: relative;
            width: 100%;
            height: 350px;
        }

        /* TABEL */
        .table-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            overflow-x: auto;
        }

        .table-box h2 {
            color: #e95488;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #f5dce5;
        }

        th {
            background: #fff0f5;
            color: #963c60;
        }

        tr:hover {
            background: #fff8fa;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            background: #ffe1ec;
            color: #d83d77;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #999;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 25px;
            color: #a16c83;
        }

        /* RESPONSIVE */
        @media(max-width: 600px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .welcome {
                padding: 20px;
            }

            .chart-container {
                padding: 15px;
            }

            .chart-box {
                height: 280px;
            }

            .btn {
                display: block;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <h2>JIMSHONEY | ADMIN</h2>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf

            <button type="submit" class="logout">
                Logout
            </button>
        </form>

    </header>


    <main class="container">

        <!-- WELCOME -->
        <section class="welcome">

            <h1>Dashboard Admin</h1>

            <p>
                Selamat datang,
                <strong>{{ auth()->user()->name }}</strong>!
            </p>

            <p>
                Pantau penjualan, kelola produk, dan kelola
                pesanan pelanggan Jimshoney Surabaya.
            </p>

        </section>


        <!-- STATISTIK PRODUK -->
        <h3 class="section-title">
            📦 Statistik Produk
        </h3>

        <section class="stats">

            <div class="stat-card">
                <h3>Total Produk</h3>
                <strong>{{ $totalProduk }}</strong>
                <small>Produk terdaftar</small>
            </div>

            <div class="stat-card">
                <h3>Total Stok</h3>
                <strong>{{ $totalStok }}</strong>
                <small>Unit tersedia</small>
            </div>

            <div class="stat-card">
                <h3>Produk Stok Habis</h3>
                <strong>{{ $stokHabis }}</strong>
                <small>Produk perlu restock</small>
            </div>

        </section>


        <!-- STATISTIK PESANAN -->
        <h3 class="section-title">
            🛍️ Statistik Pesanan
        </h3>

        <section class="stats">

            <div class="stat-card">
                <h3>Total Pesanan</h3>
                <strong>{{ $totalPesanan }}</strong>
                <small>Seluruh pesanan masuk</small>
            </div>

            <div class="stat-card">
                <h3>Menunggu</h3>
                <strong>{{ $pesananMenunggu }}</strong>
                <small>Belum diproses</small>
            </div>

            <div class="stat-card">
                <h3>Diproses</h3>
                <strong>{{ $pesananDiproses }}</strong>
                <small>Sedang dikerjakan</small>
            </div>

            <div class="stat-card">
                <h3>Selesai</h3>
                <strong>{{ $pesananSelesai }}</strong>
                <small>Pesanan selesai</small>
            </div>

        </section>


        <!-- TOTAL OMZET -->
        <section class="omzet-card">

            <h3>💰 Total Omzet</h3>

            <strong>
                Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
            </strong>

            <small>
                Dari pesanan berstatus selesai
            </small>

        </section>


        <!-- GRAFIK PENJUALAN -->
        <section class="chart-container">

            <h2>📊 Grafik Penjualan Bulanan</h2>

            <p>
                Perkembangan omzet pesanan yang telah selesai
                pada tahun {{ now()->year }}.
            </p>

            <div class="chart-box">

                <canvas id="grafikPenjualan"></canvas>

            </div>

        </section>


        <!-- GRAFIK PRODUK TERLARIS -->
        <section class="chart-container">

            <h2>🏆 Grafik Produk Terlaris</h2>

            <p>
                Lima produk dengan jumlah penjualan terbanyak.
            </p>

            <div class="chart-box">

                <canvas id="grafikProduk"></canvas>

            </div>

        </section>


        <!-- MENU ADMIN -->
        <section class="menu">

            <h2>Menu Admin</h2>

            <p>
                Pilih menu untuk mengelola toko JIMSHONEY.
            </p>

            <a href="{{ route('admin.products.index') }}" class="btn">
                👜 Kelola Produk
            </a>

            <a href="{{ route('admin.pesanan.index') }}" class="btn">
                📦 Kelola Pesanan
            </a>

            <a href="{{ route('home') }}" class="btn">
                🏠 Lihat Toko
            </a>

        </section>


        <!-- PESANAN TERBARU -->
        <section class="table-box">

            <h2>📋 Pesanan Terbaru</h2>

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pesananTerbaru as $index => $order)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $order->kode_pesanan }}
                            </td>

                            <td>
                                {{ $order->nama_pelanggan }}
                            </td>

                            <td>
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status">
                                    {{ $order->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </section>


        <!-- PRODUK TERBARU -->
        <section class="table-box">

            <h2>👜 Produk Terbaru</h2>

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($produkTerbaru as $index => $product)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $product->nama_produk }}
                            </td>

                            <td>
                                {{ $product->kategori }}
                            </td>

                            <td>
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $product->stok }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada produk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        © {{ date('Y') }} JIMSHONEY Surabaya.
        All Rights Reserved.

    </footer>


    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        // GRAFIK PENJUALAN BULANAN
        const ctxPenjualan = document
            .getElementById('grafikPenjualan')
            .getContext('2d');

        new Chart(ctxPenjualan, {

            type: 'bar',

            data: {

                labels: @json($labelBulan),

                datasets: [{

                    label: 'Total Penjualan (Rp)',

                    data: @json($dataPenjualan),

                    backgroundColor: 'rgba(233, 78, 136, 0.7)',

                    borderColor: '#e95488',

                    borderWidth: 2,

                    borderRadius: 8

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: true
                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function(value) {

                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID')
                                    .format(value);

                            }

                        }

                    }

                }

            }

        });


        // GRAFIK PRODUK TERLARIS
        const ctxProduk = document
            .getElementById('grafikProduk')
            .getContext('2d');

        new Chart(ctxProduk, {

            type: 'doughnut',

            data: {

                labels: @json($produkTerlaris->pluck('nama_produk')),

                datasets: [{

                    label: 'Jumlah Terjual',

                    data: @json($produkTerlaris->pluck('total_terjual')),

                    backgroundColor: [
                        '#e95488',
                        '#ff91b8',
                        '#ffc1d7',
                        '#c94c83',
                        '#f7a8c8'
                    ],

                    borderWidth: 2

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        position: 'bottom'
                    }

                }

            }

        });

    </script>

</body>
</html>
