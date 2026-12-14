<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectAfterLogin(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'nisn' => 'nullable|string|max:32',
            'department_code' => 'required|in:RPL,TKJ,DKV',
            'role' => 'required|in:student,examiner,kaprog',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nisn' => $data['nisn'],
            'department_code' => $data['department_code'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterLogin($user);
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        $preset = $request->validate([
            'preset' => 'required|in:student_rpl,student_tkj,examiner,kaprog',
        ])['preset'];

        $emailMap = [
            'student_rpl' => 'rafi.rpl@smk-it.sch.id',
            'student_tkj' => 'nadia.tkj@smk-it.sch.id',
            'examiner' => 'penguji@smk-it.sch.id',
            'kaprog' => 'kaprog@smk-it.sch.id',
        ];

        $user = User::where('email', $emailMap[$preset])->first();
        if (! $user) {
            return back()->withErrors(['email' => 'Akun demo belum di-seed. Jalankan `php artisan db:seed`.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterLogin($user);
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (! config('services.google.client_id')) {
            return redirect()->route('login')->with('status', 'Google OAuth belum dikonfigurasi di .env (GOOGLE_CLIENT_ID). Gunakan Login atau Akun Demo di bawah.');
        }

        return redirect()->away(
            'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
                'client_id' => config('services.google.client_id'),
                'redirect_uri' => route('auth.google.callback'),
                'response_type' => 'code',
                'scope' => 'openid email profile',
            ])
        );
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        return redirect()->route('login')->with('status', 'Callback Google OAuth siap dihubungkan dengan Client Secret institusi.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function redirectAfterLogin(User $user): RedirectResponse
    {
        return match ($user->role) {
            User::ROLE_KAPROG => redirect()->route('rules.index'),
            User::ROLE_EXAMINER => redirect()->route('examiner.index'),
            default => redirect()->route('projects.index'),
        };
    }
}
