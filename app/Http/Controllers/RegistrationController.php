<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = $request->user()
            ->registrations()
            ->with(['event.category', 'event.speaker'])
            ->latest()
            ->paginate(6);

        return view('registrations.index', compact('registrations'));
    }

    public function store(Request $request, Event $event)
    {
        if (! $event->isOpen()) {
            return back()->with('error', __('app.event_closed'));
        }

        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
        ]);

        $user = $request->user();

        $status = DB::transaction(function () use ($user, $event, $validated) {
            if (Registration::where('user_id', $user->id)->where('event_id', $event->id)->exists()) {
                return 'duplicate';
            }

            if (Registration::where('event_id', $event->id)->count() >= $event->quota) {
                return 'full';
            }

            Registration::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'nik' => $validated['nik'],
            ]);

            if (empty($user->nik)) {
                $user->update(['nik' => $validated['nik']]);
            }

            return 'ok';
        });

        if ($status === 'duplicate') {
            return back()->with('error', __('app.already_registered'));
        }
        if ($status === 'full') {
            return back()->with('error', __('app.event_full'));
        }

        return back()->with('success', __('app.registered_success'));
    }

    public function destroy(Request $request, Event $event)
    {
        $registration = Registration::where('user_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->first();

        if (! $registration) {
            return back()->with('error', __('app.not_registered'));
        }
        if ($registration->attended) {
            return back()->with('error', __('app.cannot_cancel_attended'));
        }

        $registration->delete();

        return back()->with('success', __('app.unregistered_success'));
    }

    public function submitLiveToken(Request $request, Event $event)
    {
        $validated = $request->validate([
            'live_token' => ['required', 'string', 'size:6'],
        ]);

        $registration = Registration::where('user_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->first();

        if (! $registration) {
            return back()->with('error', __('app.not_registered'));
        }
        if ($registration->attended) {
            return back()->with('error', __('app.already_attended'));
        }
        if (! $event->verifyLiveToken($validated['live_token'])) {
            return back()->with('error', __('app.token_invalid'));
        }

        $registration->markAttended('online_token');

        return back()->with('success', __('app.token_verified_success'));
    }

    public function certificate(Request $request, Event $event)
    {
        $registration = Registration::where('user_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->where('attended', true)
            ->first();

        if (! $registration) {
            return redirect()->route('events.show', $event)
                ->with('error', __('app.certificate_not_available'));
        }

        $event->load(['category', 'speaker']);
        $user = $request->user();

        return view('events.certificate', compact('event', 'registration', 'user'));
    }

    public function downloadCertificate(Request $request, Event $event)
    {
        $registration = Registration::where('user_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->where('attended', true)
            ->first();

        if (! $registration) {
            return redirect()->route('events.show', $event)
                ->with('error', __('app.certificate_not_available'));
        }

        if ($registration->certificate_status !== 'ready' || ! Storage::disk('local')->exists((string) $registration->certificate_path)) {
            return back()->with('error', __('app.certificate_still_processing'));
        }

        return Storage::disk('local')->download(
            $registration->certificate_path,
            'Sertifikat-'.$registration->certificate_code.'.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
