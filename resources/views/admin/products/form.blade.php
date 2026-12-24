
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }} | Jimshoney</title>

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

        .navbar {
            background: #e95488;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .navbar h2 {
            margin: 0;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(233, 84, 136, 0.08);
        }

        h1 {
            margin-top: 0;
            font-size: 28px;
        }

        .subtitle {
            color: #a66a83;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 8px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #efbfd0;
            border-radius: 9px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #e95488;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .btn {
            display: inline-block;
            padding: 14px 22px;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-save {
            background: #e95488;
            color: white;
        }

        .btn-save:hover {
            background: #cf3b76;
        }

        .btn-back {
            background: #fce3ed;
            color: #ba3971;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .error {
            color: #d33c57;
            font-size: 13px;
            margin-top: 6px;
        }

        .error-box {
            background: #fff0f2;
            color: #bb314b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .preview {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 10px;
            margin-top: 12px;
        }

        small {
            display: block;
            margin-top: 8px;
            color: #a66a83;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .card {
                padding: 24px;
            }

            .navbar {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <h2>JIMS HONEY | ADMIN</h2>

    <a href="{{ route('admin.products.index') }}">
        ❮ Kembali ke Kelola Produk
    </a>
</header>

<main class="container">
    <div class="card">

        <h1>
            {{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}
        </h1>

        <p class="subtitle">
            {{ isset($product)
                ? 'Perbarui informasi produk Jimshoney Surabaya.'
                : 'Masukkan informasi produk baru Jimshoney Surabaya.' }}
        </p>

        @if($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ isset($product)
                ? route('admin.products.update', $product->id)
                : route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            @if(isset($product))
                @method('PUT')
            @endif

            <label for="nama_produk">Nama Produk</label>
            <input
                type="text"
                id="nama_produk"
                name="nama_produk"
                value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
                placeholder="Contoh: Tas Selempang Jimshoney"
                required
            >

            <label for="kategori">Kategori Produk</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach(['Tas', 'Dompet', 'Jam Tangan', 'Fashion'] as $kategori)
                    <option
                        value="{{ $kategori }}"
                        @selected(old('kategori', $product->kategori ?? '') === $kategori)
                    >
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>

            <label for="deskripsi">Deskripsi Produk</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                placeholder="Masukkan deskripsi produk"
            >{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>

            <div class="row">
                <div>
                    <label for="harga">Harga Produk (Rp)</label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        min="0"
                        step="1"
                        value="{{ old('harga', $product->harga ?? '') }}"
                        placeholder="Contoh: 175000"
                        required
                    >
                </div>

                <div>
                    <label for="stok">Stok Produk</label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        min="0"
                        value="{{ old('stok', $product->stok ?? '') }}"
                        placeholder="Contoh: 15"
                        required
                    >
                </div>
            </div>

            <label for="gambar">Gambar Produk</label>
            <input
                type="file"
                id="gambar"
                name="gambar"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small>
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>

            @if(isset($product) && $product->gambar)
                <div>
                    <p>Gambar saat ini:</p>
                    <img
                        class="preview"
                        src="{{ asset($product->gambar) }}"
                        alt="{{ $product->nama_produk }}"
                    >
                </div>
            @endif

            <div class="buttons">
                <button type="submit" class="btn btn-save">
                    {{ isset($product) ? 'Simpan Perubahan' : '+ Simpan Produk' }}
                </button>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="btn btn-back"
                >
                    Batal
                </a>
            </div>

        </form>
    </div>
</main>

</body>
</html>
