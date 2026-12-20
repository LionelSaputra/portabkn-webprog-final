<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.events.index');
        }

        if ($user->isSpeaker()) {
            return redirect()->route('speaker.dashboard');
        }

        return redirect()->route('events.index');
    }
}
