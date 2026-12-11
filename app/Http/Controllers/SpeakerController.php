<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::all();
        return view('speakers.index', compact('speakers'));
    }

    public function create()
    {
        return view('speakers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'expertise'   => 'required',
            'institution' => 'required',
        ]);

        Speaker::create($request->all());

        return redirect()->route('speakers.index')->with('success', 'Pembicara berhasil ditambahkan!');
    }

    public function show($id)
    {
        $speaker = Speaker::findOrFail($id);
        return view('speakers.detail', compact('speaker'));
    }

    public function edit(Speaker $speaker)
    {
        return view('speakers.edit', compact('speaker'));
    }

    public function update(Request $request, Speaker $speaker)
    {
        $request->validate([
            'name'        => 'required',
            'expertise'   => 'required',
            'institution' => 'required',
        ]);

        $speaker->update($request->all());

        return redirect()->route('speakers.index')->with('success', 'Pembicara berhasil diperbarui!');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();

        return redirect()->route('speakers.index')->with('success', 'Pembicara berhasil dihapus!');
    }
}
