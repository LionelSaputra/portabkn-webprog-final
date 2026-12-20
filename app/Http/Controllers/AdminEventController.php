<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminEventController extends Controller
{
    public function index()
    {
        // Statistik menggunakan Laravel Collection (Sesi 9)
        $allEvents = Event::with('category')->withCount('registrations')->get();

        $stats = [
            'total_events' => $allEvents->count(),
            'open_events' => $allEvents->where('status', 'open')->count(),
            'total_quota' => $allEvents->sum('quota'),
            'total_registrations' => $allEvents->sum('registrations_count'),
        ];

        $categorySummary = $allEvents
            ->groupBy(fn ($event) => $event->category->name)
            ->map->count()
            ->sortDesc();

        $events = Event::with(['category', 'speaker'])
            ->withCount('registrations')
            ->latest()
            ->paginate(8);

        return view('admin.events.index', compact('events', 'stats', 'categorySummary'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $speakers = User::where('role', 'narasumber')->orderBy('name')->get();

        return view('admin.events.create', compact('categories', 'speakers'));
    }

    public function store(Request $request)
    {
        $data = $this->validateEvent($request);
        unset($data['image']);

        if ($path = $this->storeUploadedImage($request)) {
            $data['image_url'] = $path;
        }

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', __('app.event_created'));
    }

    public function edit(Event $event)
    {
        $categories = Category::orderBy('name')->get();
        $speakers = User::where('role', 'narasumber')->orderBy('name')->get();

        return view('admin.events.edit', compact('event', 'categories', 'speakers'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validateEvent($request);
        unset($data['image']);

        if ($path = $this->storeUploadedImage($request, $event)) {
            $data['image_url'] = $path;
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', __('app.event_updated'));
    }

    public function destroy(Event $event)
    {
        $this->deleteUploadedImage($event->image_url);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', __('app.event_deleted'));
    }

    public function participants(Event $event)
    {
        $event->load(['category', 'speaker']);
        $registrations = $event->registrations()->with('user')->latest()->get();
        $backRoute = route('admin.events.index');
        $toggleRouteName = 'admin.attendance.toggle';

        return view('events.participants', compact('event', 'registrations', 'backRoute', 'toggleRouteName'));
    }

    public function toggleAttendance(Event $event, Registration $registration)
    {
        if ($registration->event_id !== $event->id) {
            return redirect()->route('admin.events.index')->with('error', __('app.unauthorized'));
        }

        $registration->attended
            ? $registration->revertAttendance()
            : $registration->markAttended('manual');

        return back()->with('success', __('app.attendance_updated'));
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'speaker_id' => ['required', Rule::exists('users', 'id')->where('role', 'narasumber')],
            'description' => ['required', 'string', 'min:10'],
            'location' => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'quota' => ['required', 'integer', 'min:1', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'webinar_url' => ['nullable', 'url', 'max:255'],
            'material_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:open,completed'],
        ]);
    }

    private function storeUploadedImage(Request $request, ?Event $existing = null): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $filename = Str::uuid().'.'.$file->extension();
        $file->move(public_path('images/uploads'), $filename);

        if ($existing) {
            $this->deleteUploadedImage($existing->image_url);
        }

        return 'images/uploads/'.$filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
