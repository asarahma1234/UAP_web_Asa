<?php

namespace App\Http\Controllers;

use App\Models\Iphone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Facades\Storage;

class IphoneController extends Controller
{
    // GET /api/iphones (Untuk Dashboard User)
    public function index()
    {
        $iphones = Iphone::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List Data Iphone',
            'data'    => $iphones
        ], 200);
    }

    // GET /api/iphones/{id} (Detail Produk)
    public function show($id)
    {
        $iphone = Iphone::find($id);

        if (!$iphone) {
            return response()->json(['message' => 'Iphone not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $iphone
        ], 200);
    }

    // POST /api/iphones (Untuk Admin - Tambah Data)
    // STORE (Tambah Produk Baru)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'model'   => 'required',
                'storage' => 'required',
                'price'   => 'required',
                'color'   => 'required',
                'stock'   => 'required|integer', // <--- TAMBAH VALIDASI STOK
                'image'   => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            ]);

            $cleanPrice = str_replace('.', '', $request->price);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('iphones', 'public');
            }

            $iphone = Iphone::create([
                'model'   => $request->model,
                'storage' => $request->storage,
                'price'   => $cleanPrice,
                'color'   => $request->color,
                'stock'   => $request->stock, // <--- SIMPAN STOK
                'image'   => $imagePath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produk Berhasil Ditambahkan',
                'data'    => $iphone
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    // PATCH /api/iphones/{id} (Untuk Admin - Update Data)
    // UPDATE (Perbaikan)
    // UPDATE DATA (Pakai POST + _method: PATCH)
    public function update(Request $request, $id)
    {
        $iphone = Iphone::find($id);
        if (!$iphone) return response()->json(['message' => 'Not Found'], 404);

        $cleanPrice = str_replace('.', '', $request->price);

        $iphone->model   = $request->model;
        $iphone->storage = $request->storage;
        $iphone->price   = $cleanPrice;
        $iphone->color   = $request->color;

        // Cek apakah user mengirim update stok
        if($request->has('stock')) {
            $iphone->stock = $request->stock; // <--- UPDATE STOK
        }

        if ($request->hasFile('image')) {
            if ($iphone->image) Storage::disk('public')->delete($iphone->image);
            $iphone->image = $request->file('image')->store('iphones', 'public');
        }

        $iphone->save();

        return response()->json(['success' => true, 'message' => 'Updated'], 200);
    }

    // DELETE /api/iphones/{id} (Untuk Admin - Hapus Data)
    public function destroy($id)
    {
        $iphone = Iphone::find($id);

        if (!$iphone) {
            return response()->json(['message' => 'Iphone not found'], 404);
        }

        // Hapus gambar dari penyimpanan
        if ($iphone->image) {
            Storage::disk('public')->delete($iphone->image);
        }

        $iphone->delete();

        return response()->json([
            'success' => true,
            'message' => 'Iphone Deleted Successfully'
        ], 200);
    }
}
