<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    // 1. GET - Menampilkan semua data
    public function index()
    {
        $events = Event::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar semua event berhasil diambil',
            'data' => $events
        ], 200);
    }

    // 2. GET by ID - Menampilkan detail satu data
    public function show($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data event tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail event berhasil diambil',
            'data' => $event
        ], 200);
    }

    // 3. POST - Menambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'materi' => 'required|string',
            'durasi' => 'required|integer',
        ]);

        $event = Event::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Event baru berhasil ditambahkan',
            'data' => $event
        ], 201);
    }

    // 4. PUT - Mengubah data
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data event tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'sometimes|required|string|max:255',
            'kategori' => 'sometimes|required|string|max:100',
            'deskripsi' => 'sometimes|required|string',
            'materi' => 'sometimes|required|string',
            'durasi' => 'sometimes|required|integer',
        ]);

        $event->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data event berhasil diperbarui',
            'data' => $event
        ], 200);
    }

    // 5. DELETE - Menghapus data
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data event tidak ditemukan'
            ], 404);
        }

        $event->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data event berhasil dihapus'
        ], 200);
    }
}