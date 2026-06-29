<?php

namespace App\Http\Controllers;

use App\Support\PersianNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login', [
            'pageTitle' => 'ورود به مشتری‌یار',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'max:100'],
        ], [
            'email.required' => 'لطفاً ایمیل را وارد کنید.',
            'email.email' => 'ایمیل واردشده درست نیست.',
            'email.max' => 'ایمیل واردشده بیش از حد طولانی است.',
            'password.required' => 'لطفاً رمز ورود را وارد کنید.',
            'password.max' => 'رمز ورود واردشده بیش از حد طولانی است.',
        ]);

        $key = $this->rateLimitKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'تلاش‌های ناموفق زیاد بوده است. لطفاً چند لحظه بعد دوباره تلاش کنید.',
            ]);
        }

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'status' => 'active'], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'ایمیل یا رمز ورود درست نیست.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $request->user()?->forceFill([
            'last_login_at' => now(),
        ])->save();

        return redirect()->intended(route('dashboard'))->with('success', 'با موفقیت وارد شدید.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'با موفقیت خارج شدید.');
    }

    private function rateLimitKey(Request $request): string
    {
        $email = Str::lower((string) $request->input('email'));
        $email = PersianNumber::normalize($email);

        return 'login|'.$email.'|'.$request->ip();
    }
}
