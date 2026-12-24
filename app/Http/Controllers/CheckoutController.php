<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Daftar warna Tas Luli.
     */
    private array $warnaLuli = [
        'Maroon',
        'Hitam',
        'Cream',
        'Cokelat Tua',
        'Caramel',
    ];

    /**
     * Memeriksa apakah produk merupakan Tas Luli.
     */
    private function isLuli(Product $product): bool
    {
        return stripos($product->nama_produk, 'Luli') !== false;
    }

    /**
     * MENAMPILKAN HALAMAN CHECKOUT.
     */
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += (float) $item['harga'] * (int) $item['jumlah'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    /**
     * MENYIMPAN PESANAN.
     */
    public function store(Request $request)
    {
        // Validasi data pelanggan.
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:1000',
            'metode_pembayaran' => 'required|in:QRIS,Transfer Bank',
        ]);

        // Mengambil keranjang dari session.
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Proses penyimpanan menggunakan database transaction.
        $order = DB::transaction(function () use ($data, $cart) {

            $total = 0;
            $items = [];

            /*
             * 1. Memeriksa produk, warna, jumlah, dan stok.
             */
            foreach ($cart as $id => $item) {

                if (
                    !is_array($item) ||
                    !isset($item['jumlah']) ||
                    !is_numeric($item['jumlah'])
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Data keranjang tidak valid. Silakan ulangi pembelian.',
                    ]);
                }

                $product = Product::whereKey($id)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk yang sudah tidak tersedia.',
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                if ($jumlah < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Jumlah produk tidak valid.',
                    ]);
                }

                if ($product->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok ' . $product->nama_produk .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $product->stok,
                    ]);
                }

                /*
                 * Validasi warna Tas Luli.
                 */
                if ($this->isLuli($product)) {

                    $warna = $item['warna'] ?? '';

                    if (!in_array($warna, $this->warnaLuli, true)) {
                        throw ValidationException::withMessages([
                            'cart' => 'Silakan pilih warna Tas Luli yang valid.',
                        ]);
                    }

                } else {
                    $warna = 'Default';
                }

                /*
                 * Harga diambil dari database.
                 */
                $harga = (float) $product->harga;

                $subtotal = $harga * $jumlah;

                $total += $subtotal;

                $items[] = [
                    'product' => $product,
                    'jumlah' => $jumlah,
                    'warna' => $warna,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];
            }

            /*
             * 2. Membuat pesanan utama.
             */
            $order = Order::create([
                'kode_pesanan' => 'JH-TEMP-' . Str::uuid(),
                'nama_pelanggan' => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'total_harga' => $total,
                'status' => 'Menunggu',
            ]);

            /*
             * 3. Membuat kode pesanan otomatis.
             *
             * Contoh:
             * JH-000001-11-2026
             */
            $order->update([
                'kode_pesanan' => sprintf(
                    'JH-%06d-%s',
                    $order->id,
                    $order->created_at->format('m-Y')
                ),
            ]);

            /*
             * 4. Menyimpan detail setiap produk.
             */
            foreach ($items as $item) {

                $product = $item['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'harga' => $item['harga'],
                    'jumlah' => $item['jumlah'],
                    'warna' => $item['warna'],
                    'subtotal' => $item['subtotal'],
                ]);

                /*
                 * 5. Mengurangi stok produk.
                 */
                $product->decrement('stok', $item['jumlah']);
            }

            return $order;
        });

        /*
         * 6. Menyimpan ID pesanan untuk halaman sukses.
         */
        $request->session()->put('checkout_order_id', $order->id);

        /*
         * 7. Mengosongkan keranjang setelah transaksi berhasil.
         */
        $request->session()->forget('cart');

        /*
         * 8. Mengarahkan pelanggan ke halaman pembayaran.
         */
        return redirect(URL::signedRoute('payment.show', ['order' => $order->id]));
    }

    /**
     * HALAMAN PESANAN BERHASIL.
     */
    public function success(int $id)
    {
        $order = Order::with('items')->findOrFail($id);

        // Memastikan pesanan berasal dari sesi pelanggan.
        if ((int) session('checkout_order_id') !== (int) $order->id) {
            abort(404);
        }

        return view('checkout.success', compact('order'));
    }
}