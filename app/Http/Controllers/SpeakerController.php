<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('category')
            ->withCount([
                'registrations',
                'registrations as attended_count' => fn ($q) => $q->where('attended', true),
            ])
            ->where('speaker_id', $request->user()->id)
            ->orderBy('event_date')
            ->get();

        $stats = [
            'assigned_events' => $events->count(),
            'total_registrations' => $events->sum('registrations_count'),
            'total_attended' => $events->sum('attended_count'),
        ];

        return view('speaker.dashboard', compact('events', 'stats'));
    }

    public function participants(Request $request, Event $event)
    {
        if ($event->speaker_id !== $request->user()->id) {
            return redirect()->route('speaker.dashboard')->with('error', __('app.unauthorized'));
        }

        $event->load(['category', 'speaker']);
        $registrations = $event->registrations()->with('user')->latest()->get();
        $backRoute = route('speaker.dashboard');
        $toggleRouteName = 'speaker.attendance.toggle';

        return view('events.participants', compact('event', 'registrations', 'backRoute', 'toggleRouteName'));
    }

    public function toggleAttendance(Request $request, Event $event, Registration $registration)
    {
        if ($event->speaker_id !== $request->user()->id || $registration->event_id !== $event->id) {
            return redirect()->route('speaker.dashboard')->with('error', __('app.unauthorized'));
        }

        $registration->attended
            ? $registration->revertAttendance()
            : $registration->markAttended('manual');

        return back()->with('success', __('app.attendance_updated'));
    }
}
