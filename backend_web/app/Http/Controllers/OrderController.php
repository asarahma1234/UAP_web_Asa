<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Iphone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Penting untuk transaksi database

class OrderController extends Controller
{
    // USER: Beli Produk
    public function store(Request $request)
    {
        $request->validate([
            'iphone_id' => 'required|exists:iphones,id',
            'quantity'  => 'required|integer|min:1'
        ]);

        // Gunakan DB Transaction agar aman (kalau gagal, stok tidak berkurang)
        return DB::transaction(function () use ($request) {

            // 1. Ambil Data Iphone
            $iphone = Iphone::lockForUpdate()->find($request->iphone_id);

            // 2. Cek Stok
            if ($iphone->stock < $request->quantity) {
                return response()->json(['message' => 'Stok habis atau tidak cukup!'], 400);
            }

            // 3. Hitung Total Harga
            $totalPrice = $iphone->price * $request->quantity;

            // 4. KURANGI STOK (Ini syarat soal)
            $iphone->decrement('stock', $request->quantity);

            // 5. Buat Data Order
            $order = Order::create([
                'user_id'     => $request->user()->id, // Ambil ID dari token login
                'iphone_id'   => $iphone->id,
                'quantity'    => $request->quantity,
                'total_price' => $totalPrice,
                'status'      => 'success'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembelian Berhasil!',
                'data'    => $order
            ], 201);
        });
    }

    // ADMIN: Lihat Riwayat Pesanan (Menampilkan Relasi)
    public function index()
    {
        // Ambil order beserta data user dan data iphone (Eager Loading)
        $orders = Order::with(['user', 'iphone'])->latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $orders
        ]);
    }
}
