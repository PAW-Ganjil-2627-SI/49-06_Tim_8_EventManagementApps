<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar semua pembicara berhasil diambil',
            'data'    => Speaker::all(),
        ], 200);
    }

    public function show($id)
    {
        $speaker = Speaker::find($id);
        if (!$speaker) {
            return response()->json(['status' => 'error', 'message' => 'Data pembicara tidak ditemukan'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $speaker], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'expertise'      => 'required|string',
            'institution'    => 'required|string|max:255',
            'portfolio_link' => 'nullable|string|max:255',
        ]);

        $speaker = Speaker::create($validated);
        return response()->json([
            'status'  => 'success',
            'message' => 'Data pembicara berhasil ditambahkan',
            'data'    => $speaker,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $speaker = Speaker::find($id);
        if (!$speaker) {
            return response()->json(['status' => 'error', 'message' => 'Data pembicara tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name'           => 'sometimes|required|string|max:255',
            'expertise'      => 'sometimes|required|string',
            'institution'    => 'sometimes|required|string|max:255',
            'portfolio_link' => 'nullable|string|max:255',
        ]);

        $speaker->update($validated);
        return response()->json([
            'status'  => 'success',
            'message' => 'Data pembicara berhasil diperbarui',
            'data'    => $speaker,
        ], 200);
    }

    public function destroy($id)
    {
        $speaker = Speaker::find($id);
        if (!$speaker) {
            return response()->json(['status' => 'error', 'message' => 'Data pembicara tidak ditemukan'], 404);
        }
        $speaker->delete();
        return response()->json(['status' => 'success', 'message' => 'Data pembicara berhasil dihapus'], 200);
    }
}
