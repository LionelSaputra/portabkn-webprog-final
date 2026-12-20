<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $query = Event::with(['category', 'speaker'])->withCount('registrations');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('speaker', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        // Urutkan status 'open' di atas 'completed', lalu berdasarkan tanggal terdekat
        $events = $query->orderBy('status', 'desc')
            ->orderBy('event_date', 'asc')
            ->paginate(6)
            ->withQueryString();

        $allEvents = Event::select(['id', 'status'])->get();
        $summary = [
            'total_events' => $allEvents->count(),
            'open_events' => $allEvents->where('status', 'open')->count(),
        ];

        return view('events.index', compact('events', 'categories', 'summary'));
    }

    public function show(Request $request, Event $event)
    {
        $event->load(['category', 'speaker'])->loadCount('registrations');

        $user = $request->user();
        $registration = $user
            ? $event->registrations()->where('user_id', $user->id)->first()
            : null;

        $canAccessRoom = $registration !== null
            || ($user && ($user->isAdmin() || $user->id === $event->speaker_id));

        return view('events.show', compact('event', 'registration', 'canAccessRoom'));
    }
}
