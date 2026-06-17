<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return User::orderByDesc('created_at')->get()->map(fn ($u) => [
            ...AuthController::pub($u),
            'completed' => $u->attempts()->where('status', 'completed')->count(),
            'avg' => (int) round($u->attempts()->where('status', 'completed')->avg('score') ?? 0),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,employee',
            'department' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'role' => $data['role'],
            'department' => $data['department'] ?? '',
            'password' => Hash::make($data['password'] ?? 'Quiz1234!'),
        ]);
        return AuthController::pub($user);
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Cannot delete yourself'], 422);
        }
        $user->attempts()->delete();
        $user->delete();
        return ['ok' => true];
    }
}
