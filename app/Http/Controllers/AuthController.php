<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse as Redirect;

class AuthController extends Controller
{
    // Splash first, as the old splash.php did. The flag is set by the splash and consumed by the login GET.
    public function splash(Request $request): View
    {
        $request->session()->put('splash_ok', true);

        return view('auth.splash', ['next' => $request->query('next') === 'register' ? route('register') : route('login')]);
    }

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (! $this->splashSeen($request)) {
            return redirect()->route('splash');
        }

        return view('auth.login', ['intro' => true]);
    }

    public function login(Request $request): View|RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // One message for both cases, so the form does not reveal which emails have accounts
        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Admins land on the admin panel without the arrive fade, as before.
        // Everyone else shows the leaving fade on the login page, then arrives at the target with ?from=login.
        if ($request->user()->role === 'admin') {
            return view('auth.login-success', ['target' => redirect()->intended(route('admin.dashboard'))->getTargetUrl()]);
        }

        $target = redirect()->intended('/')->getTargetUrl();
        $target .= (str_contains($target, '?') ? '&' : '?') . 'from=login';

        return view('auth.login-success', ['target' => $target]);
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (! $this->splashSeen($request)) {
            return redirect()->route('splash', ['next' => 'register']);
        }

        return view('auth.register', ['intro' => true]);
    }

    // A validation error sends the form back with old input; that is not a fresh visit, so no splash
    private function splashSeen(Request $request): bool
    {
        return $request->session()->pull('splash_ok', false) || $request->session()->hasOldInput();
    }

    public function register(Request $request): RedirectResponse
    {
        // Same checks as the old register.php, plus a minimum password length
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'same:cpassword'],
            'cpassword' => ['required', 'string'],
        ], [
            'password.same' => 'Password tidak sama.',
        ]);

        User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'user',
        ]);

        return redirect()->route('login')->with('status', 'Akun dibuat. Silakan login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
