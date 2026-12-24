<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        // SESUAIKAN dengan nama kolom di tabel orders kamu
        $total  = $order->total_harga;
        $isQris = str_contains(strtolower($order->metode_pembayaran), 'qris');

        $uploadUrl = URL::signedRoute('payment.upload', $order);

        return view('payment', compact('order', 'total', 'isQris', 'uploadUrl'));
    }

    public function upload(Request $request, Order $order)
    {
        $request->validate([
            'bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'bukti.required' => 'Pilih foto bukti pembayaran dulu.',
            'bukti.image'    => 'File harus berupa gambar.',
            'bukti.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $order->payment_proof = $request->file('bukti')->store('bukti', 'public');
        $order->paid_at = now();
        $order->save();

        return redirect(URL::signedRoute('payment.show', $order))
            ->with('success', 'Bukti terkirim. Pembayaran akan dicek admin.');
    }
}
