<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = DB::table('users')
            ->where('email', strtolower(trim($request->email)))
            ->where('is_active', 1)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        $request->session()->put('booth_user', [
            'id' => $user->id,
            'full_name' => $user->full_name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('booth.payment');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'min:6'],
        ]);

        $email = strtolower(trim($request->email));
        $exists = DB::table('users')->where('email', $email)->exists();

        if ($exists) {
            return back()->withErrors(['email' => 'Email sudah terdaftar.'])->withInput();
        }

        DB::table('users')->insert([
            'full_name' => trim($request->full_name),
            'email' => $email,
            'password_hash' => Hash::make($request->password),
            'role' => 'member',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('auth.login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('booth_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('booth.start');
    }
}