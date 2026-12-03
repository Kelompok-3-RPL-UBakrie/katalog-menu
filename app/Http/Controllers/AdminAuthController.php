<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'id_admin' => 'required|string',
            'password' => 'required|string',
        ], [
            'id_admin.required' => 'ID Admin wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $admin = Admin::where('id_admin', $request->id_admin)->first();

        if ($admin && Hash::check($request->password, $admin->password) && $admin->role === 'admin') {
            Session::put('admin_logged_in', true);
            Session::put('admin_id', $admin->id_admin);
            Session::put('admin_nama', $admin->nama);
            Session::put('admin_role', $admin->role);

            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, ' . $admin->nama . '!');
        }

        return back()->withErrors([
            'login_error' => 'ID Admin atau Password salah!',
        ])->withInput($request->only('id_admin'));
    }

    public function dashboard()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login_error' => 'Silakan login terlebih dahulu.']);
        }

        $menus = Menu::all();
        return view('admin.dashboard', compact('menus'));
    }

    public function logout()
    {
        Session::forget(['admin_logged_in', 'admin_id', 'admin_nama', 'admin_role']);
        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }
}