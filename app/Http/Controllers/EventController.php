<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('speaker')->latest()->get();
        $ringkasan = Speaker::withCount('events')->orderByDesc('events_count')->get();

        return view('events.index', compact('events', 'ringkasan'));
    }

    public function create()
    {
        $speakers = Speaker::all();
        return view('events.create', compact('speakers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'speaker_id' => 'nullable|exists:speakers,id',
            'judul'      => 'required|string|max:255',
            'kategori'   => 'required|string|max:100',
            'durasi'     => 'required|string|max:100',
            'deskripsi'  => 'required|string',
            'materi'     => 'required|string',
        ]);

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $speakers = Speaker::all();
        return view('events.edit', compact('event', 'speakers'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'speaker_id' => 'nullable|exists:speakers,id',
            'judul'      => 'required|string|max:255',
            'kategori'   => 'required|string|max:100',
            'durasi'     => 'required|string|max:100',
            'deskripsi'  => 'required|string',
            'materi'     => 'required|string',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }
}