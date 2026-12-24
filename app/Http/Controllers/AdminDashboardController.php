<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // STATISTIK PRODUK
        $totalProduk = Product::count();

        $totalStok = Product::sum('stok');

        $stokHabis = Product::where('stok', '<=', 0)->count();

        $produkTerbaru = Product::latest()
            ->take(5)
            ->get();

        // STATISTIK PESANAN
        $totalPesanan = Order::count();

        $pesananMenunggu = Order::where(
            'status', 'Menunggu'
        )->count();

        $pesananDiproses = Order::where(
            'status', 'Diproses'
        )->count();

        $pesananSelesai = Order::where(
            'status', 'Selesai'
        )->count();

        // TOTAL OMZET
        $totalPenjualan = Order::where(
            'status', 'Selesai'
        )->sum('total_harga');

        // PESANAN TERBARU
        $pesananTerbaru = Order::latest()
            ->take(5)
            ->get();

        // PRODUK TERLARIS
        $produkTerlaris = OrderItem::selectRaw(
            'nama_produk, SUM(jumlah) as total_terjual'
        )
            ->groupBy('nama_produk')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // GRAFIK PENJUALAN BULANAN
        $penjualanBulanan = Order::where('status', 'Selesai')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as bulan, SUM(total_harga) as total')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'bulan');

        $labelBulan = [
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];

        $dataPenjualan = collect(range(1, 12))
            ->map(function ($bulan) use ($penjualanBulanan) {
                return (float) ($penjualanBulanan[$bulan] ?? 0);
            })
            ->all();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalStok',
            'stokHabis',
            'produkTerbaru',
            'totalPesanan',
            'pesananMenunggu',
            'pesananDiproses',
            'pesananSelesai',
            'totalPenjualan',
            'pesananTerbaru',
            'produkTerlaris',
            'labelBulan',
            'dataPenjualan'
        ));
    }
}