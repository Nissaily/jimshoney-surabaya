
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Produk | Jimshoney Surabaya</title>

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
            padding: 20px 6%;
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
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background: #e95488;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn:hover {
            background: #d63c77;
        }

        .btn-edit {
            background: #a95c8b;
        }

        .btn-delete {
            background: #dc4560;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #f5dce5;
        }

        th {
            background: #fff0f5;
        }

        .gambar {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .success {
            background: #e6f8ed;
            color: #287849;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .navbar {
                flex-wrap: wrap;
            }

            .actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <h2>JIMS HONEY | ADMIN</h2>

        <a href="{{ route('admin.dashboard') }}">
            ❮ Kembali ke Dashboard
        </a>
    </header>

    <main class="container">

        <div class="header">
            <div>
                <h1>Kelola Produk</h1>
                <p>Daftar produk Jimshoney Surabaya</p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="btn">
                + Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">

            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->gambar)
                                    <img
                                        class="gambar"
                                        src="{{ asset($product->gambar) }}"
                                        alt="{{ $product->nama_produk }}">
                                @else
                                    Tidak ada gambar
                                @endif
                            </td>

                            <td>{{ $product->nama_produk }}</td>

                            <td>{{ $product->kategori }}</td>

                            <td>
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>

                            <td>{{ $product->stok }}</td>

                            <td>
                                <div class="actions">

                                    <a class="btn btn-edit"
                                       href="{{ route('admin.products.edit', $product->id) }}">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>

</body>
</html>
