<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $users = User::all();
        return view('users.index', ['users' => $users]);
    }

    public function create()
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('users.create', [
            'roles' => ['owner' => 'Owner', 'admin' => 'Admin', 'kasir' => 'Kasir'],
            'permissions' => User::getAvailablePermissions(),
        ]);
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses untuk membuat user.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:owner,admin,kasir',
            'permissions' => 'required|array',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['permissions'] = array_values($validated['permissions']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses untuk edit user.');
        }

        if ($user->role === 'superadmin') {
            abort(403, 'Tidak dapat edit superadmin.');
        }

        return view('users.edit', [
            'user' => $user,
            'roles' => ['owner' => 'Owner', 'admin' => 'Admin', 'kasir' => 'Kasir'],
            'permissions' => User::getAvailablePermissions(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses untuk update user.');
        }

        if ($user->role === 'superadmin') {
            abort(403, 'Tidak dapat edit superadmin.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role' => 'required|in:owner,admin,kasir',
            'permissions' => 'required|array',
        ]);

        $validated['permissions'] = array_values($validated['permissions']);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Anda tidak memiliki akses untuk hapus user.');
        }

        if ($user->role === 'superadmin') {
            return back()->with('error', 'Tidak dapat menghapus Superadmin.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
