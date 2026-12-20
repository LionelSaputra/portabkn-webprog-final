<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminSpeakerController extends Controller
{
    public function index()
    {
        $speakers = User::where('role', 'narasumber')->withCount('speakingEvents')->orderBy('name')->get();

        return view('admin.speakers.index', compact('speakers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'institution' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'institution' => $validated['institution'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'narasumber',
        ]);

        return redirect()->route('admin.speakers.index')->with('success', __('app.speaker_created'));
    }

    public function edit(User $speaker)
    {
        if (! $speaker->isSpeaker()) {
            return redirect()->route('admin.speakers.index')->with('error', __('app.unauthorized'));
        }

        $speakers = User::where('role', 'narasumber')->withCount('speakingEvents')->orderBy('name')->get();
        $editingSpeaker = $speaker;

        return view('admin.speakers.index', compact('speakers', 'editingSpeaker'));
    }

    public function update(Request $request, User $speaker)
    {
        if (! $speaker->isSpeaker()) {
            return redirect()->route('admin.speakers.index')->with('error', __('app.unauthorized'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($speaker->id)],
            'institution' => ['nullable', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'institution' => $validated['institution'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $speaker->update($data);

        return redirect()->route('admin.speakers.index')->with('success', __('app.speaker_updated'));
    }

    public function destroy(User $speaker)
    {
        if (! $speaker->isSpeaker()) {
            return redirect()->route('admin.speakers.index')->with('error', __('app.unauthorized'));
        }

        if ($speaker->speakingEvents()->exists()) {
            return redirect()->route('admin.speakers.index')->with('error', __('app.speaker_in_use'));
        }

        $speaker->delete();

        return redirect()->route('admin.speakers.index')->with('success', __('app.speaker_deleted'));
    }
}
