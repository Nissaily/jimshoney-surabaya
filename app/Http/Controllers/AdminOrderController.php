<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $pesanan = Order::with('items')
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    // Menampilkan detail pesanan
public function show(string $id)
{
    $pesanan = Order::with('items')->findOrFail($id);

    return view('admin.pesanan.show', compact('pesanan'));
}

    // Mengubah status pesanan
    public function updateStatus(Request $request,string $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai,Dibatalkan',
        ]);

        $order = Order::findOrFail($id);

        $order->status = $request->status;
        $order->save();

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }
}