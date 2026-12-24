
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil | Jimshoney</title>
    <style>
        body {
            background: #fff3f7;
            font-family: Arial, sans-serif;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
            color: #452537;
        }
        .card {
            background: white;
            padding: 45px;
            border-radius: 18px;
            text-align: center;
            max-width: 500px;
            margin: 20px;
        }
        h1 { color: #e95488; }
        a {
            display: inline-block;
            background: #e95488;
            color: white;
            text-decoration: none;
            padding: 13px 25px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size:65px;">✅</div>

        <h1>Pesanan Berhasil Dibuat!</h1>

        <p>Terima kasih, {{ $order->nama_pelanggan }}.</p>

        <p>Kode Pesanan:</p>
        <h2>{{ $order->kode_pesanan }}</h2>

        <p>
            Total:
            <strong>
                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
            </strong>
        </p>

        <p>Status: {{ $order->status }}</p>

        <p>Silakan tunggu konfirmasi pesanan dari admin.</p>

        <a href="{{ route('home') }}">Kembali ke Toko</a>
    </div>
</body>
</html>
