<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $peserta = Peserta::latest()->get();
        return view('peserta.index', compact('peserta'));
    }

    public function create()
    {
        return view('peserta.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'instansi'     => 'required|string|max:255',
            'nomor_kontak' => 'required|string|max:20',
            'email'        => 'required|email|unique:peserta,email',
        ]);

        Peserta::create($validated);

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil ditambahkan.');
    }

    public function edit(Peserta $peserta)
    {
        return view('peserta.edit', compact('peserta'));
    }

    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'instansi'     => 'required|string|max:255',
            'nomor_kontak' => 'required|string|max:20',
            'email'        => 'required|email|unique:peserta,email,' . $peserta->id,
        ]);

        $peserta->update($validated);

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Peserta $peserta)
    {
        $peserta->delete();
        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil dihapus.');
    }
}