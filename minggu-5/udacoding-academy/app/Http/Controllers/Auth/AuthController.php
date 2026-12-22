<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Login dengan rate limiting (maks 5 percobaan/menit per email + IP) dan cek status aktif.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$detik} detik.",
                ]);
        }

        // Cek apakah akun dinonaktifkan admin sebelum login penuh
        $user = User::where('email', $credentials['email'])->first();
        if ($user !== null && !$user->is_active) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun kamu sedang dinonaktifkan oleh admin.']);
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            $sisa = RateLimiter::remaining($throttleKey, 5);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Email atau password salah. Sisa percobaan sebelum dibatasi: {$sisa} kali.",
                ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $loggedIn = $request->user();
        $tujuan = match ($loggedIn->role) {
            'admin'  => route('admin.dashboard'),
            'mentor' => route('mentor.articles.index'),
            default  => route('peserta.kelas-saya'),
        };

        return redirect()
            ->intended($tujuan)
            ->with('sukses', "Selamat datang kembali, {$loggedIn->name}!");
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:120'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'peserta',
            'is_active' => true,
        ]);

        // Mengirim email verifikasi (masuk ke storage/logs/laravel.log jika MAIL_MAILER=log)
        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('verification.notice')
            ->with('sukses', 'Registrasi berhasil! Link verifikasi email telah dikirim (cek Mailtrap atau storage/logs/laravel.log).');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('beranda')
            ->with('sukses', 'Kamu berhasil logout.');
    }
}
