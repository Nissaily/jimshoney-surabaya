<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman utama Customer Jimshoney.
     * Menampilkan produk terbaru dan filter kategori.
     */
    public function index(Request $request)
    {
        // Mengambil kategori dari URL
        $kategori = $request->query('kategori');

        // Mengambil data produk dari database
        $query = Product::query();

        // Filter produk berdasarkan kategori
        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        // Mengurutkan produk dari yang terbaru
        $products = $query->latest()->get();

        // Menghitung jumlah produk setiap kategori
        $jumlahKategori = [
            'Tas' => Product::where('kategori', 'Tas')->count(),
            'Dompet' => Product::where('kategori', 'Dompet')->count(),
            'Jam Tangan' => Product::where('kategori', 'Jam Tangan')->count(),
            'Fashion' => Product::where('kategori', 'Fashion')->count(),
        ];

        // Mengirim data produk ke halaman Customer
        return view('products.index', compact(
            'products',
            'jumlahKategori',
            'kategori'
        ));
    }

    /**
     * Menampilkan detail produk dan pilihan warna.
     */
    public function show(int $id)
    {
        // Mencari produk berdasarkan ID
        $product = Product::findOrFail($id);

        // Membuat slug berdasarkan nama produk
        // Contoh: Tas Luli menjadi tas-luli
        // JHW 01 menjadi jhw-01
        $slugProduk = Str::slug($product->nama_produk);

        // Mengambil konfigurasi warna berdasarkan produk
        $varianProduk = config(
            'produk_varian.' . $slugProduk,
            []
        );

        // Menentukan gambar awal produk
        $gambarAwal = !empty($varianProduk)
            ? reset($varianProduk)
            : $product->gambar;

        // Mengirim data produk dan varian ke halaman detail
        return view('products.show', compact(
            'product',
            'varianProduk',
            'gambarAwal',
            'slugProduk'
        ));
    }
}