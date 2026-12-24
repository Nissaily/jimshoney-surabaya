
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | Jimshoney</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff3f7;
            color: #49303b;
        }

        header {
            background: #e94e88;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        h1, h2 {
            color: #e94e88;
        }

        h2 {
            font-size: 19px;
            margin-top: 0;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #e94e88;
            text-decoration: none;
            font-weight: bold;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-item {
            margin-bottom: 12px;
        }

        .info-item small {
            display: block;
            color: #999;
            margin-bottom: 5px;
        }

        .info-item strong {
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            background: #ffe1ec;
            color: #963c60;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #ffe1ec;
            color: #963c60;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .total {
            text-align: right;
            font-size: 20px;
            color: #e94e88;
            font-weight: bold;
            margin-top: 20px;
        }

        .whatsapp {
            display: inline-block;
            background: #25D366;
            color: white;
            padding: 13px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }

        .whatsapp:hover {
            background: #1da851;
        }

        .empty {
            color: #999;
            text-align: center;
            padding: 20px;
        }

        .warna {
            color: #e94e88;
            font-size: 13px;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            .container {
                padding: 15px;
                margin: 15px auto;
            }

            .card {
                padding: 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            header {
                padding: 15px;
                font-size: 13px;
            }

            .total {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2 style="color:white; margin:0;">JIMSHONEY | ADMIN</h2>

    <a href="{{ route('admin.pesanan.index') }}">
        Kembali ke Pesanan
    </a>
</header>

<div class="container">

    <a href="{{ route('admin.pesanan.index') }}" class="back">
        ← Kembali ke Daftar Pesanan
    </a>

    <h1>Detail Pesanan</h1>
    <p>Informasi lengkap transaksi pelanggan JIMSHONEY.</p>

    {{-- INFORMASI PELANGGAN --}}
    <div class="card">

        <h2>Informasi Pesanan</h2>

        <div class="info-grid">

            <div class="info-item">
                <small>Kode Pesanan</small>
                <strong>{{ $pesanan->kode_pesanan }}</strong>
            </div>

            <div class="info-item">
                <small>Nama Pelanggan</small>
                <strong>{{ $pesanan->nama_pelanggan }}</strong>
            </div>

            <div class="info-item">
                <small>Nomor WhatsApp</small>
                <strong>{{ $pesanan->no_hp }}</strong>
            </div>

            <div class="info-item">
                <small>Metode Pembayaran</small>
                <strong>{{ $pesanan->metode_pembayaran }}</strong>
            </div>

            <div class="info-item">
                <small>Status Pesanan</small>
                <span class="status">{{ $pesanan->status }}</span>
            </div>

            <div class="info-item">
                <small>Tanggal Pesanan</small>
                <strong>
                    {{ $pesanan->created_at->format('d-m-Y H:i') }}
                </strong>
            </div>

        </div>

        <div class="info-item" style="margin-top:15px;">
            <small>Alamat Pengiriman</small>
            <strong>{{ $pesanan->alamat }}</strong>
        </div>

    </div>

    {{-- DETAIL PRODUK --}}
    <div class="card">

        <h2>Produk yang Dipesan</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Warna</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pesanan->items as $index => $item)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $item->nama_produk }}</td>

                        <td>
                            <span class="warna">
                                {{ $item->warna ?? 'Default' }}
                            </span>
                        </td>

                        <td>
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->jumlah }}</td>

                        <td>
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada detail produk.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="total">
            Total Pembayaran:
            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
        </div>

    </div>

    {{-- WHATSAPP --}}
    <div class="card">

        <h2>Hubungi Pelanggan</h2>

        <p>
            Hubungi {{ $pesanan->nama_pelanggan }}
            untuk konfirmasi pesanan.
        </p>

        @php
            $nomor = preg_replace('/\D+/', '', $pesanan->no_hp);

            if (str_starts_with($nomor, '0')) {
                $nomor = '62' . substr($nomor, 1);
            } elseif (str_starts_with($nomor, '8')) {
                $nomor = '62' . $nomor;
            }

            $pesan = "Halo Kak {$pesanan->nama_pelanggan}, "
                . "kami dari JIMSHONEY ingin mengonfirmasi pesanan "
                . "dengan kode {$pesanan->kode_pesanan}. "
                . "Total pembayaran Rp "
                . number_format($pesanan->total_harga, 0, ',', '.')
                . ". Terima kasih sudah berbelanja di JIMSHONEY.";

            $waLink = "https://wa.me/{$nomor}?text=" . urlencode($pesan);
        @endphp

        @if(!empty($nomor))

            <a href="{{ $waLink }}"
               target="_blank"
               rel="noopener noreferrer"
               class="whatsapp">

                ☎ Hubungi via WhatsApp

            </a>

        @else

            <p style="color:red;">
                Nomor WhatsApp pelanggan belum tersedia.
            </p>

        @endif
            @if ($pesanan->payment_proof)
    <img src="{{ asset('storage/'.$pesanan->payment_proof) }}" width="300" alt="Bukti pembayaran">
@endif
    </div>

</div>

</body>
</html>
