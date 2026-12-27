<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $d = $request->validate(['name' => 'required|string|max:100', 'email' => 'required|email|unique:users,email', 'password' => 'required|string|min:8', 'role' => 'required|in:admin,staf']);
        User::create($d + ['active' => true]);
        ActivityLog::record('Tambah pengguna', "{$d['email']} ({$d['role']})");

        return back()->with('ok', 'Pengguna ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => 'required|in:admin,staf',
            'password' => 'nullable|string|min:8',
        ]);
        if ($user->role === 'admin' && $d['role'] !== 'admin' && User::where('role', 'admin')->where('active', true)->count() <= 1) {
            return back()->with('err', 'Harus tersisa minimal satu admin aktif.');
        }
        if ($user->id === $request->user()->id && $d['role'] !== 'admin') {
            return back()->with('err', 'Anda tidak dapat menurunkan peran akun sendiri.');
        }
        if (empty($d['password'])) {
            unset($d['password']);
        }
        $user->update($d);
        ActivityLog::record('Ubah pengguna', $user->email.' diperbarui'.(isset($d['password']) ? ' (password direset)' : ''));

        return back()->with('ok', 'Data pengguna diperbarui.');
    }

    public function toggle(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }
        if ($user->active && $user->role === 'admin' && User::where('role', 'admin')->where('active', true)->count() <= 1) {
            return back()->with('err', 'Harus tersisa minimal satu admin aktif.');
        }
        $user->update(['active' => ! $user->active]);
        ActivityLog::record('Ubah pengguna', $user->email.($user->active ? ' diaktifkan' : ' dinonaktifkan'));

        return back()->with('ok', 'Status pengguna diperbarui.');
    }
}
