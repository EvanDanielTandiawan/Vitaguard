<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;
use App\Models\Doctor;

class UserController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', User::class);
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,dokter,member',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'Akun berhasil ditambahkan');
    }

    public function edit(User $user = null)
    {
        $user = auth()->user();

        $layout = $user->role === 'member'
            ? 'layouts.eshop'
            : 'layouts.adminlte4';

        $member = $user->member;
        $doctor = $user->doctor;

        return view('users.edit', compact(
            'user',
            'layout',
            'member',
            'doctor'
        ));
    }

    public function update(Request $request, User $user = null)
    {
        $user = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }


        if ($user->role === 'member' && $user->member) {

            $user->member->update([
                'name'       => $request->name,
                'email'      => $request->email,
                'phone'      => $request->phone,
                'birth_date' => $request->birth_date,
                'address'    => $request->address,
            ]);
        }


        if ($user->role === 'dokter' && $user->doctor) {

            $user->doctor->update([
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'bio'   => $request->bio,
            ]);
        }

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete-permission', auth()->user());
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Akun berhasil dihapus.');
    }
}
