<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LoginLog;
use App\Models\SchoolAccount;
use App\Models\Setting;

class AuthController extends Controller
{
    public function showLogin()
    {
        $loginLogo = Setting::where('key', 'login_logo')->value('value');
        return view('auth.login', compact('loginLogo'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|min:3|max:60',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 1. Login Admin
        if ($request->username === 'admin' && Auth::attempt(['email' => 'admin@rpl3.local', 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // 2. Cek Akun Sekolah dari Database
        $schoolAccount = SchoolAccount::where('username', $request->username)->first();
        $isValidSchool = $schoolAccount && Hash::check($request->password, $schoolAccount->password);

        // 3. Cek Akun Bawaan (RPL3 / RPL3)
        $isDefaultStudent = ($request->username === 'RPL3' && $request->password === 'RPL3');

        if ($isValidSchool || $isDefaultStudent) {
            $studentUser = User::firstOrCreate(
                ['email' => 'siswa@rpl3.local'],
                [
                    'name' => 'Siswa RPL 3',
                    'password' => Hash::make('RPL3'),
                    'role' => 'user',
                ]
            );

            Auth::login($studentUser);
            $request->session()->regenerate();
            session(['visitor_fullname' => $request->fullname]);

            LoginLog::create([
                'fullname' => $request->fullname,
                'username' => $request->username,
                'ip_address' => $request->ip(),
                'is_read' => false,
            ]);

            return redirect()->route('home');
        }

        return back()->withErrors(['login' => 'Username atau password salah!'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}