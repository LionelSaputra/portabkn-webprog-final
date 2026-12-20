<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function redirectTo(): string
    {
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            return route('admin.events.index');
        }

        if ($user && $user->isSpeaker()) {
            return route('speaker.dashboard');
        }

        return route('events.index');
    }
}
