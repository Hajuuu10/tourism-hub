<?php

namespace App\Http\Controllers;

use App\Models\Tourist;
use App\Models\UmkmMerchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    private const PORTALS = [
        'wisatawan' => [
            'title' => 'Login Wisatawan',
            'subtitle' => 'Masuk untuk membeli tiket dan melihat jadwal Anda.',
            'action' => 'login',
            'register' => 'register',
        ],
        'umkm' => [
            'title' => 'Login Tenant UMKM',
            'subtitle' => 'Masuk untuk mengajukan booth pada event Dinas.',
            'action' => 'umkm.login',
            'register' => 'umkm.register',
        ],
        'admin' => [
            'title' => 'Login Admin Dispar',
            'subtitle' => 'Khusus petugas Dinas Pariwisata.',
            'action' => 'admin.login',
            'register' => null,
        ],
    ];

    public static function homeRoute(?string $role): string
    {
        return match ($role) {
            'admin' => 'admin.dashboard',
            'umkm' => 'umkm.dashboard',
            default => 'home',
        };
    }

    // ---------- LOGIN (dipakai 3 portal) ----------

    public function showLogin(string $portal)
    {
        return view('auth.login', ['config' => self::PORTALS[$portal]]);
    }

    public function login(Request $request, string $portal)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Akun harus sesuai portal yang dipakai
        if ($request->user()->role !== $portal) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun ini bukan akun '.$portal.'. Gunakan halaman login yang sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route(self::homeRoute($portal));
    }

    // ---------- REGISTER WISATAWAN ----------

    public function showRegisterWisatawan()
    {
        return view('auth.register-wisatawan');
    }

    public function registerWisatawan(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'origin_city' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'wisatawan',
            ]);

            Tourist::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'origin_city' => $data['origin_city'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    // ---------- REGISTER UMKM ----------

    public function showRegisterUmkm()
    {
        return view('auth.register-umkm');
    }

    public function registerUmkm(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'business_name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:kuliner,kriya,penginapan,rest_area,sewa_motor'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'umkm',
            ]);

            UmkmMerchant::create([
                'user_id' => $user->id,
                'name' => $data['business_name'],
                'category' => $data['category'],
                'phone' => $data['phone'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('umkm.dashboard')->with('success', 'Registrasi UMKM berhasil.');
    }

    // ---------- LOGOUT ----------

    public function logout(Request $request)
    {
        $role = $request->user()->role;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(match ($role) {
            'admin' => 'admin.login',
            'umkm' => 'umkm.login',
            default => 'login',
        });
    }
}