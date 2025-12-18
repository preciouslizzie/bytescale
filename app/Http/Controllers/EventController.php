<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        return response()->json(Event::all(), 200);
    }

    public function store(Request $request)
{

    if ($request->has('events') && !$request->has('event')) {
        $request->merge(['event' => $request->input('events')]);
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'event' => 'required|string|max:255',
        'date' => 'required|date',
        'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('picture')) {
        $validated['picture'] = $request->file('picture')->store('events', 'public');
    }

    $event = Event::create($validated);

    return response()->json([
        'message' => 'Event created successfully',
        'event' => $event
    ], 201);
}


public function update(Request $request, $id)
{
    $event = Event::find($id);

    if (!$event) {
        return response()->json(['message' => 'Event not found'], 404);
    }

    // Normalize: if "events" exists, rename it to "event"
    if ($request->has('events') && !$request->has('event')) {
        $request->merge(['event' => $request->input('events')]);
    }

    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'event' => 'sometimes|string|max:255',
        'date' => 'sometimes|date',
        'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('picture')) {
        if ($event->picture && Storage::disk('public')->exists($event->picture)) {
            Storage::disk('public')->delete($event->picture);
        }
        $validated['picture'] = $request->file('picture')->store('events', 'public');
    }

    $event->update($validated);

    return response()->json([
        'message' => 'Event updated successfully',
        'event' => $event
    ], 200);
}
}
