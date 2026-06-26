<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\EventRegistration;
use App\Models\Event;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    use FileUploadTrait;

    public function register(Request $request, $eventId)
    {
        $event = Event::find($eventId);
        if (!$event) return response()->json(['success' => false, 'message' => 'Event not found'], 404);

        $data = $request->all();
        $data['event_id'] = $eventId;

        if ($request->hasFile('userImage')) {
            $data['user_image'] = $this->uploadFile($request->file('userImage'), 'events/registrations');
        } elseif ($request->userImage) {
            $data['user_image'] = $request->userImage;
        }

        if (!$data['user_image'] ?? null) {
            return response()->json(['success' => false, 'message' => 'Profile photo is required'], 400);
        }

        if (($data['payment_type'] ?? 'cash') === 'digital') {
            $data['payment_status'] = 'completed';
        } else {
            $data['payment_status'] = 'pending';
        }

        $registration = EventRegistration::create($data);

        $event->rsvp_count = ($event->rsvp_count || 0) + 1;
        $event->save();

        return response()->json(['success' => true, 'message' => 'Event registration successful!', 'data' => $registration], 201);
    }

    public function getEventRegistrations($eventId)
    {
        $list = EventRegistration::where('event_id', $eventId)->latest()->get();
        return response()->json(['success' => true, 'message' => 'Registrations retrieved', 'data' => $list]);
    }

    public function getMyRegistrations(Request $request)
    {
        $list = EventRegistration::where('email', $request->user()->email)->with('event')->get();
        return response()->json(['success' => true, 'message' => 'My registrations retrieved', 'data' => $list]);
    }

    public function getAllRegistrations()
    {
        $list = EventRegistration::with('event')->latest()->get();
        return response()->json(['success' => true, 'message' => 'All registrations retrieved', 'data' => $list]);
    }

    public function updatePaymentStatus(Request $request, $registrationId)
    {
        $request->validate(['paymentStatus' => 'required|in:pending,completed,failed']);

        $reg = EventRegistration::find($registrationId);
        if (!$reg) return response()->json(['success' => false, 'message' => 'Registration not found'], 404);

        $reg->payment_status = $request->paymentStatus;
        $reg->save();

        return response()->json(['success' => true, 'message' => 'Payment status updated', 'data' => $reg]);
    }

    public function checkin(Request $request)
    {
        $reg = EventRegistration::find($request->registrationId);
        if (!$reg) return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);

        if ($reg->checked_in) return response()->json(['success' => false, 'message' => 'Already checked in'], 400);

        $reg->checked_in = true;
        $reg->checked_in_at = now();
        $reg->save();

        AuditLog::create([
            'action' => 'EVENT_TICKET_CHECKIN',
            'admin_id' => $request->user()->id,
            'details' => ['registrationId' => $reg->id, 'attendeeName' => $reg->full_name, 'eventId' => $reg->event_id],
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => "Check-in successful for {$reg->full_name}!", 'data' => $reg]);
    }
}
