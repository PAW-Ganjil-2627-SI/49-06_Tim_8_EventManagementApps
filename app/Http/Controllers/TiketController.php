<?php

namespace App\Http\Controllers;

use App\Models\TransaksiTiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index()
    {
        return view('tiket.index');
    }

    public function kelolaTiket()
    {
        $transaksi = TransaksiTiket::latest()->get();
        return view('tiket.kelola_tiket', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'ticket_select' => 'required|string',
        ]);

        // Mapping resmi paket tiket di server (mencegah manipulasi dari browser)
        $packages = [
            '150000|50'  => ['tipe' => 'Early Bird', 'harga' => 150000, 'kuota' => 50],
            '250000|200' => ['tipe' => 'Regular',    'harga' => 250000, 'kuota' => 200],
            '500000|30'  => ['tipe' => 'VIP',        'harga' => 500000, 'kuota' => 30],
        ];

        if (!array_key_exists($validated['ticket_select'], $packages)) {
            return back()->withErrors(['ticket_select' => 'Pilihan paket tiket tidak valid.']);
        }

        $pkg = $packages[$validated['ticket_select']];

        TransaksiTiket::create([
            'tipe_tiket'     => $pkg['tipe'],
            'harga'          => $pkg['harga'],
            'kuota_tersedia' => $pkg['kuota'] . ' Kursi',
            'nama_lengkap'   => $validated['nama_lengkap'],
        ]);

        return redirect()->route('tiket.kelola')->with('success', 'Transaksi tiket berhasil disimpan.');
    }

    public function destroy($id)
    {
        $tiket = TransaksiTiket::findOrFail($id);
        $tiket->delete();

        return redirect()->route('tiket.kelola')->with('success', 'Data tiket berhasil dihapus.');
    }
}