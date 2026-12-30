<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaApiController extends Controller
{
    public function index()
    {
        $data = Peserta::all();
        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'instansi'     => 'required|string|max:255',
            'nomor_kontak' => 'required|string|max:20',
            'email'        => 'required|email|unique:peserta,email',
        ]);

        $peserta = Peserta::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data peserta berhasil ditambahkan',
            'data'    => $peserta,
        ], 201);
    }

    public function show($id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $peserta,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama_lengkap' => 'sometimes|required|string|max:255',
            'instansi'     => 'sometimes|required|string|max:255',
            'nomor_kontak' => 'sometimes|required|string|max:20',
            'email'        => 'sometimes|required|email|unique:peserta,email,' . $peserta->id,
        ]);

        $peserta->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data peserta berhasil diubah',
            'data'    => $peserta,
        ], 200);
    }

    public function destroy($id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $peserta->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data peserta berhasil dihapus',
        ], 200);
    }
}