<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan daftar kegiatan
    public function index()
    {
        $events = Event::latest()->paginate(10);

        return view('events.index', compact('events'));
    }

    // Menampilkan formulir tambah kegiatan
    public function create()
    {
        return view('events.create');
    }

    // Menyimpan kegiatan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:150',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after:start_at',
            'status' => 'required|in:draft,open,closed',
        ]);

        Event::create($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    // Menampilkan formulir edit kegiatan
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // Memperbarui kegiatan
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:150',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after:start_at',
            'status' => 'required|in:draft,open,closed',
        ]);

        $event->update($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Kegiatan berhasil diperbarui!');
    }

    // Menghapus kegiatan
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Kegiatan berhasil dihapus!');
    }
}