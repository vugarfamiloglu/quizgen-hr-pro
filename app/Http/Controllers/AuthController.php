<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public static function pub(User $u): array
    {
        return ['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'role' => $u->role, 'department' => $u->department];
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($cred, true)) {
            return response()->json(['message' => 'Invalid email or password'], 422);
        }
        $request->session()->regenerate();
        return ['user' => self::pub(Auth::user())];
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return ['ok' => true];
    }

    public function me(Request $request)
    {
        $u = $request->user();
        return ['user' => $u ? self::pub($u) : null];
    }
}
