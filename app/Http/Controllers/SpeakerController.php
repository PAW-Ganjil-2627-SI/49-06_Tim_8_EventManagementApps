<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index(Request $request)
    {
        $events= Event::orderBy ('title')->get();
        $speakers = Speaker::with('event')
            ->when($request->event_id,
                fn($q, $id) => $q->where('event_id', $id))
            ->get();
        return view('speakers.index', compact('speakers','events'));
    }

    public function create()
    {
         $event = Event::orderBy('title')->get();
        return view('speakers.create', compact('events'));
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

    public function edit(Speaker $id)
    {
        $speaker = Speaker::findOrFail($id);
        $events = Event::orderBy('title')->get();
        return view('speakers.edit', compact('speaker', 'events'));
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