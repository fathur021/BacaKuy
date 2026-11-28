<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class TeamController extends Controller
{
    /**
     * Display the team list.
     */
    public function team(Request $request): View
    {
        $users = User::latest()->get(['id', 'name', 'email', 'role', 'created_at']);
        $currentUser = $request->user();

        return view('cms.team', compact('users', 'currentUser'));
    }

    /**
     * Store a new team member.
     */
    public function storeMember(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role' => ['required', 'in:pembaca,admin'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('cms.team')->with('success', 'Anggota baru ditambahkan.');
    }

    /**
     * Update a member's role.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:pembaca,admin'],
        ]);

        if ($request->user()->is($user)) {
            return back()->withErrors(['role' => 'Peran diri sendiri tidak dapat diubah.']);
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Peran anggota berhasil diperbarui.');
    }
}
