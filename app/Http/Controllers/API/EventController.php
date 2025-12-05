<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
{
    return \App\Models\Event::with('room')->orderBy('date','asc')->get();
}

public function show($id)
{
    $event = \App\Models\Event::with('room')->findOrFail($id);
    if ($event->poster) {
        $event->poster = asset('storage/' . $event->poster);
    }
    return $event;
}


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
            'time' => 'nullable|string',
            'duration' => 'nullable|integer',
            'max_participants' => 'nullable|integer',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster'] = $path;
        }

        $event = Event::create($data);

        return response()->json($event, 201);
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'room_id' => 'sometimes|required|exists:rooms,id',
            'date' => 'sometimes|required|date',
            'time' => 'nullable|string',
            'duration' => 'nullable|integer',
            'max_participants' => 'nullable|integer',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            // remove old poster if exists
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster'] = $path;
        }

        $event->update($data);

        return response()->json($event);
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }
        $event->delete();
        return response()->json(null, 204);
    }

}
