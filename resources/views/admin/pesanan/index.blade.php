
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | Jimshoney</title>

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
            max-width: 1200px;
            margin: 35px auto;
            padding: 25px;
            background: white;
            border-radius: 15px;
            overflow-x: auto;
        }

        h1 {
            color: #e94e88;
        }

        .success {
            padding: 12px;
            background: #d8f5df;
            color: #236b36;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error {
            padding: 12px;
            background: #ffe0e0;
            color: #a52222;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #ffe1ec;
            color: #963c60;
        }

        select, button {
            padding: 9px;
            border-radius: 7px;
            border: 1px solid #ddd;
        }

        button {
            background: #e94e88;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #cf3672;
        }

        .detail {
            display: inline-block;
            padding: 9px 14px;
            background: #e94e88;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .detail:hover {
            background: #cf3672;
        }

        .empty {
            text-align: center;
            padding: 30px;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            color: #e94e88;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h2>JIMSHONEY | ADMIN</h2>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</header>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

    <h1>Kelola Pesanan</h1>
    <p>Daftar pesanan yang masuk dari pelanggan Jimshoney Surabaya.</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(isset($pesanan) && $pesanan->count() > 0)

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Pesanan</th>
                <th>Nama Pelanggan</th>
                <th>WhatsApp</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Ubah Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pesanan as $index => $order)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>{{ $order->kode_pesanan }}</td>

                <td>{{ $order->nama_pelanggan }}</td>

                <td>{{ $order->no_hp }}</td>

                <td>
                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                </td>

                <td>{{ $order->metode_pembayaran }}</td>

                <td>{{ $order->status }}</td>

                <td>
                    <form action="{{ route('admin.pesanan.update', $order->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <select name="status" required>
                            @foreach(['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'] as $status)
                                <option value="{{ $status }}"
                                    {{ $order->status == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit">Simpan</button>
                    </form>
                </td>

                <td>
                    <a href="{{ route('admin.pesanan.show', $order->id) }}"
                       class="detail">
                        Detail
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @else

        <div class="empty">
            <h3>Belum Ada Pesanan</h3>
            <p>Pesanan pelanggan akan muncul di halaman ini.</p>
        </div>

    @endif

</div>

</body>
</html>
