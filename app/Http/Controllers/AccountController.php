<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function form()
    {
        return view('account.password');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['current_password' => 'required', 'password' => 'required|string|min:8|confirmed']);
        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }
        $request->user()->update(['password' => $data['password']]);
        ActivityLog::record('Ganti password', 'Password diperbarui');

        return redirect()->route('dashboard')->with('ok', 'Password berhasil diganti.');
    }
}
