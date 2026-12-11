<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TransaksiTiket;
use Illuminate\Http\Request;

class TiketApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar transaksi tiket berhasil diambil',
            'data'    => TransaksiTiket::all(),
        ], 200);
    }

    public function show($id)
    {
        $tiket = TransaksiTiket::find($id);
        if (!$tiket) {
            return response()->json(['status' => 'error', 'message' => 'Data tiket tidak ditemukan'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $tiket], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe_tiket'     => 'required|string|max:100',
            'harga'          => 'required|integer',
            'kuota_tersedia' => 'required|string|max:100',
            'nama_lengkap'   => 'required|string|max:255',
        ]);

        $tiket = TransaksiTiket::create($validated);
        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi tiket berhasil ditambahkan',
            'data'    => $tiket,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $tiket = TransaksiTiket::find($id);
        if (!$tiket) {
            return response()->json(['status' => 'error', 'message' => 'Data tiket tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'tipe_tiket'     => 'sometimes|required|string|max:100',
            'harga'          => 'sometimes|required|integer',
            'kuota_tersedia' => 'sometimes|required|string|max:100',
            'nama_lengkap'   => 'sometimes|required|string|max:255',
        ]);

        $tiket->update($validated);
        return response()->json([
            'status'  => 'success',
            'message' => 'Transaksi tiket berhasil diperbarui',
            'data'    => $tiket,
        ], 200);
    }

    public function destroy($id)
    {
        $tiket = TransaksiTiket::find($id);
        if (!$tiket) {
            return response()->json(['status' => 'error', 'message' => 'Data tiket tidak ditemukan'], 404);
        }
        $tiket->delete();
        return response()->json(['status' => 'success', 'message' => 'Transaksi tiket berhasil dihapus'], 200);
    }
}
