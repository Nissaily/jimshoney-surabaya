<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran | Jimshoney</title>
    <style>
        body { margin:0; background:#fff4f8; color:#3b1f3a; font-family:Arial,sans-serif; }
        header { background:#e94e88; color:#fff; padding:16px 24px; font-weight:bold; }
        main { max-width:440px; margin:32px auto; background:#fff; padding:24px; border-radius:12px; }
        .total { font-size:28px; color:#e94e88; font-weight:bold; }
        .qris { display:block; width:100%; max-width:300px; margin:16px auto; }
        .rek { border:1px solid #f4b6cd; border-radius:8px; padding:12px; margin:10px 0; }
        input, button { width:100%; box-sizing:border-box; margin-top:8px; padding:12px; }
        button { background:#e94e88; color:#fff; border:0; border-radius:8px; cursor:pointer; }
        .rek button { width:auto; padding:6px 14px; }
        .ok { background:#e6f6ea; padding:12px; border-radius:8px; }
        .error { color:#b00020; }
    </style>
</head>
<body>
<header>JIMS HONEY | PEMBAYARAN</header>

<p style="text-align:center">
    <a href="{{ route('home') }}" style="color:#e94e88">Kembali ke beranda</a>
</p>

<main>
    @if (session('success'))
        <p class="ok">{{ session('success') }}</p>
    @endif

    <p>Pesanan #{{ $order->id }}, total pembayaran:</p>
    <div class="total">Rp {{ number_format($total, 0, ',', '.') }}</div>

    @if ($isQris)
        <img class="qris" src="{{ asset('images/qris.png') }}" alt="Kode QRIS Jimshoney">
        <p>Scan dengan m-banking atau e-wallet, masukkan nominal sesuai total di atas, lalu simpan buktinya.</p>
    @else
        <p>Transfer sesuai total ke salah satu rekening:</p>
        {{-- GANTI dengan rekening asli toko --}}
        @foreach ([['BCA', '5600449186'], ['BCA', '8221677129']] as [$bank, $nomor])
            <div class="rek">
                <b>{{ $bank }}</b><br>{{ $nomor }} a.n. Rohmatun Nissa<br>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $nomor }}'); this.textContent='Tersalin'">Salin nomor</button>
            </div>
        @endforeach
    @endif

    @if ($order->payment_proof)
        <p class="ok">Bukti sudah diterima, menunggu pengecekan admin.</p>
    @else
        <form action="{{ $uploadUrl }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="bukti">Foto bukti pembayaran (JPG/PNG, maks. 2 MB)</label>
            <input type="file" id="bukti" name="bukti" accept="image/png,image/jpeg" required>
            @error('bukti') <p class="error">{{ $message }}</p> @enderror
            <button type="submit">Kirim bukti pembayaran</button>
        </form>
    @endif
</main>
</body>
</html>
