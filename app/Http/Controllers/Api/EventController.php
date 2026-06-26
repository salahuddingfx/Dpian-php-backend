<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Event;
use App\Models\EventSeating;
use App\Models\Member;
use Illuminate\Http\Request;

class EventController extends Controller
{
    use FileUploadTrait;

    public function index()
    {
        $events = Event::orderBy('date', 'asc')->get();
        return response()->json(['success' => true, 'message' => 'Events retrieved', 'data' => $events]);
    }

    public function show($eventId)
    {
        $event = Event::find($eventId);
        if (!$event) return response()->json(['success' => false, 'message' => 'Event not found'], 404);
        return response()->json(['success' => true, 'message' => 'Event detail retrieved', 'data' => $event]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['description'] ?? null)) $data['description'] = json_decode($data['description'], true);
        if (is_string($data['location'] ?? null)) $data['location'] = json_decode($data['location'], true);

        if ($request->hasFile('banner')) {
            $data['banner'] = $this->uploadFile($request->file('banner'), 'events');
        }

        $event = Event::create($data);
        return response()->json(['success' => true, 'message' => 'Event created', 'data' => $event], 201);
    }

    public function update(Request $request, $eventId)
    {
        $event = Event::find($eventId);
        if (!$event) return response()->json(['success' => false, 'message' => 'Event not found'], 404);

        $data = $request->all();
        if (is_string($data['title'] ?? null)) $data['title'] = json_decode($data['title'], true);
        if (is_string($data['description'] ?? null)) $data['description'] = json_decode($data['description'], true);
        if (is_string($data['location'] ?? null)) $data['location'] = json_decode($data['location'], true);

        if ($request->hasFile('banner')) {
            $this->deleteFile($event->banner);
            $data['banner'] = $this->uploadFile($request->file('banner'), 'events');
        }

        $event->fill($data);
        $event->save();

        return response()->json(['success' => true, 'message' => 'Event updated', 'data' => $event]);
    }

    public function destroy($eventId)
    {
        $event = Event::find($eventId);
        if (!$event) return response()->json(['success' => false, 'message' => 'Event not found'], 404);

        $event->delete();
        return response()->json(['success' => true, 'message' => 'Event deleted']);
    }

    public function seating($eventId)
    {
        $seating = EventSeating::where('event_id', $eventId)->get();
        return response()->json(['success' => true, 'message' => 'Event seating retrieved', 'data' => $seating]);
    }

    public function bookSeat(Request $request, $eventId)
    {
        $member = Member::where('user_id', $request->user()->id)->first();
        if (!$member) return response()->json(['success' => false, 'message' => 'Need an active alumni profile to book.'], 400);

        $existing = EventSeating::where('event_id', $eventId)->where('occupied_by', $member->id)->first();
        if ($existing) {
            return response()->json(['success' => false, 'message' => "Already booked Table {$existing->table_number}, Seat {$existing->seat_number}."], 400);
        }

        $seat = EventSeating::updateOrCreate(
            ['event_id' => $eventId, 'table_number' => $request->table_number, 'seat_number' => $request->seat_number],
            ['occupied_by' => $member->id, 'occupied_by_name' => $member->name['en'] ?? '', 'batch' => $member->batch]
        );

        return response()->json(['success' => true, 'message' => 'Seat booked successfully', 'data' => $seat]);
    }
}
