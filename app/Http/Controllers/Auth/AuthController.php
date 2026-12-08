<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */


    public function showLoginForm()
    {
        return view('auth.admin.login');
    }

    //   if failed attemps reach 5 times: show error
    protected function ensureIsNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'throttle' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minute'  => ceil($seconds / 60),
                ]),
            ]);
        }
    }

    // unique key for RateLimiter based on ip and mobile
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower($request->input('phone')) . '|' . $request->ip()
        );
    }

    protected function customizeRememberCookieLifetime(int $minutes): void

    {
        //
        /** @var \Illuminate\Auth\SessionGuard $guard */

        $guard = Auth::guard('web');
        $user = $guard->user();

        if ($user) {
            $cookieName = $guard->getRecallerName();

            $recallerValue = $user->getAuthIdentifier() . '|' . $user->getRememberToken() . '|' . $user->getAuthPassword();

            Cookie::queue(
                Cookie::make(
                    $cookieName,
                    $recallerValue,
                    $minutes,
                    null,
                    null,
                    config('session.secure'),
                    true
                )
            );
        }
    }


    public function login(AuthRequest $request)
    {
        $this->ensureIsNotRateLimited($request);
        // authentication is proccessed here loaded from LoginRequest
        $credentials = $request->only('phone', 'password');
        $remember    = $request->boolean('remember');

        // مرحله ۱: لاگین می‌کنیم اما remember را به لاراول false می‌دهیم
        // تا لاراول خودش کوکی پیش‌فرض ۵ ساله را در صف قرار ندهد!
        if (! Auth::attempt($credentials, false)) {
            // save the failed attempt
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'phone' => 'شماره تلفن یا رمز عبور وارد شده نادرست است.',
            ]);
        }
        // if login was as success clear failed attemps
        RateLimiter::clear($this->throttleKey($request));

        // بازسازی سشن
        $request->session()->regenerate();

        // if user checked remember me button create one
        if ($remember) {
            $this->customizeRememberCookieLifetime(120);
        }

        // هدایت کاربر
        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}