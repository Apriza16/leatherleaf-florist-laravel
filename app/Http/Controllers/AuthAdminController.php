<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthAdminController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($request->username === 'admin' && $request->password === '123') {
            session([
                'admin_logged_in' => true,
                'admin_nama' => 'Admin Leatherleaf',
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau password salah. Gunakan akun demo: admin / 123.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_nama']);

        return redirect()->route('portal');
    }
}