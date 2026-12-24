<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    /**
     * Mengambil daftar warna berdasarkan konfigurasi produk.
     */
    private function daftarWarna(Product $product): array
    {
        $slugProduk = Str::slug($product->nama_produk);

        return config('produk_varian.' . $slugProduk, []);
    }

    /**
     * Validasi dan mengambil pilihan warna produk.
     */
    private function validasiPilihan(
        Product $product,
        Request $request
    ): string {

        $varianProduk = $this->daftarWarna($product);

        // Produk memiliki pilihan warna
        if (!empty($varianProduk)) {

            $request->validate([
                'warna' => [
                    'required',
                    'string',
                    Rule::in(array_keys($varianProduk)),
                ],
            ], [
                'warna.required' =>
                    'Silakan pilih warna produk terlebih dahulu.',

                'warna.in' =>
                    'Pilihan warna produk tidak valid.',
            ]);

            return $request->input('warna');
        }

        // Produk tanpa pilihan warna
        return 'Default';
    }

    /**
     * Membuat data produk untuk keranjang.
     */
    private function dataKeranjang(
        Product $product,
        int $jumlah,
        string $warna
    ): array {

        return [
            'id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'harga' => $product->harga,
            'jumlah' => $jumlah,
            'gambar' => $product->gambar,
            'warna' => $warna,
        ];
    }


/**
 * BELI SEKARANG
 * Produk langsung menuju checkout tanpa melalui keranjang.
 */
public function buyNow(Request $request, int $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'jumlah' => 'required|integer|min:1',
    ]);

    $jumlah = (int) $request->input('jumlah');

    if ($product->stok < 1) {
        return back()->withInput()
            ->with('error', 'Stok produk habis.');
    }

    if ($jumlah > $product->stok) {
        return back()->withInput()
            ->with('error', 'Jumlah melebihi stok tersedia.');
    }

    // Validasi warna produk
    $warna = $this->validasiPilihan($product, $request);

    // Keranjang khusus pembelian langsung
    $cart = [
        $product->id => $this->dataKeranjang(
            $product,
            $jumlah,
            $warna
        ),
    ];

    $request->session()->put('cart', $cart);

    // Tandai sebagai pembelian langsung
    $request->session()->put('direct_buy', true);

    return redirect()->route('checkout.index')
        ->with('success', 'Silakan lengkapi data pesanan dan pembayaran.');
}


    /**
     * MENAMPILKAN KERANJANG.
     */
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        $total = 0;

        foreach ($cart as $item) {

            $total +=
                (float) $item['harga'] *
                (int) $item['jumlah'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * TAMBAH KE KERANJANG.
     */
    public function add(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($product->stok < 1) {

            return back()->withInput()
                ->with('error', 'Stok produk sedang habis.');
        }

        $jumlah = (int) $request->input('jumlah');

        if ($jumlah > $product->stok) {

            return back()->withInput()
                ->with('error', 'Jumlah melebihi stok tersedia.');
        }

        // Mengambil warna sesuai produk
        $warna = $this->validasiPilihan($product, $request);

        // Mengambil keranjang sebelumnya
        $cart = $request->session()->get('cart', []);

        $jumlahLama = isset($cart[$id])
            ? (int) $cart[$id]['jumlah']
            : 0;

        // Mencegah warna berbeda tercampur
        if (
            isset($cart[$id]) &&
            ($cart[$id]['warna'] ?? 'Default') !== $warna
        ) {

            return back()->withInput()
                ->with(
                    'error',
                    'Produk sudah ada di keranjang dengan warna berbeda. Hapus produk sebelumnya jika ingin memilih warna lain.'
                );
        }

        // Menghitung jumlah baru
        $jumlahBaru = $jumlahLama + $jumlah;

        if ($jumlahBaru > $product->stok) {

            return back()->withInput()
                ->with('error', 'Jumlah melebihi stok tersedia.');
        }

        // Menyimpan produk dan warna
        $cart[$id] = $this->dataKeranjang(
            $product,
            $jumlahBaru,
            $warna
        );

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan ke keranjang!'
            );
    }

    /**
     * MENGUBAH JUMLAH PRODUK.
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = $request->session()->get('cart', []);

        if (!isset($cart[$id])) {

            return redirect()->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $product = Product::findOrFail($id);

        if ($product->stok < 1) {

            return redirect()->route('cart.index')
                ->with('error', 'Stok produk sudah habis.');
        }

        $jumlah = (int) $request->input('jumlah');

        if ($jumlah > $product->stok) {

            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia. Stok saat ini: '
                . $product->stok
            );
        }

        // Memperbarui jumlah tanpa menghapus warna
        $cart[$id]['jumlah'] = $jumlah;

        $cart[$id]['harga'] = $product->harga;

        $cart[$id]['nama_produk'] = $product->nama_produk;

        $cart[$id]['gambar'] = $product->gambar;

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with(
                'success',
                'Jumlah produk berhasil diperbarui.'
            );
    }

    /**
     * MENGHAPUS PRODUK DARI KERANJANG.
     */
    public function remove(Request $request, int $id)
    {
        $cart = $request->session()->get('cart', []);

        unset($cart[$id]);

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with(
                'success',
                'Produk berhasil dihapus dari keranjang.'
            );
    }
}
