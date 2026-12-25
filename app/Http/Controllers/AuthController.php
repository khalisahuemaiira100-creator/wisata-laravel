<?php
namespace App\Http\Controllers;

use App\Models\{AuditLog, Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($cred, $r->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        AuditLog::catat('login', 'users', Auth::id());
        return redirect()->intended(Auth::user()->adalah('wisatawan') ? route('beranda') : route('admin.dashboard'));
    }

    public function formDaftar() { return view('auth.daftar'); }

    public function daftar(Request $r)
    {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
        ]);
        try {
            $user = User::create($data + ['role_id' => Role::where('nama_role', 'wisatawan')->value('id')]);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Terjadi jika formulir terkirim dua kali bersamaan; akun pertama sudah tersimpan.
            return redirect()->route('login')->withInput($r->only('email'))
                ->withErrors(['email' => 'Email ini sudah terdaftar. Silakan masuk dengan kata sandi yang Anda buat.']);
        }
        Auth::login($user);
        return redirect()->route('beranda')->with('sukses', 'Registrasi berhasil.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('beranda');
    }
}
