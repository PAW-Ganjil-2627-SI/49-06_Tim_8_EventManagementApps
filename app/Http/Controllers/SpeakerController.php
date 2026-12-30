<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::with('event')->latest()->get();
        return view('speakers.index', compact('speakers', 'ringkasan'));
    }

    public function create()
    {
        return view('speakers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'expertise'      => 'required|string',
            'institution'    => 'required|string|max:255',
            'portfolio_link' => 'nullable|string|max:255',
        ]);

        Speaker::create($validated);

        return redirect()->route('speakers.index')->with('success', 'Data pembicara berhasil ditambahkan.');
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
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'expertise'      => 'required|string',
            'institution'    => 'required|string|max:255',
            'portfolio_link' => 'nullable|string|max:255',
        ]);

        $speaker->update($validated);

        return redirect()->route('speakers.index')->with('success', 'Data pembicara berhasil diperbarui.');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();
        return redirect()->route('speakers.index')->with('success', 'Data pembicara berhasil dihapus.');
    }
}