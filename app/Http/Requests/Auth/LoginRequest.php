<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone_number' => ['required', 'string'],
            'email' => ['nullable', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.required' => 'شماره تلفن الزامی میباشد',
            'email.email' => 'ایمیل وارد شده معتبر نمیباشد',
            'password.required' => 'رمز عبور الزامی میباشد',
        ];
    }
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('phone_number', 'password');
        $remember    = $this->boolean('remember');

        // مرحله ۱: لاگین می‌کنیم اما remember را به لاراول false می‌دهیم
        // تا لاراول خودش کوکی پیش‌فرض ۵ ساله را در صف قرار ندهد!
        if (! Auth::attempt($credentials, false)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'phone_number' => 'شماره تلفن یا رمز عبور وارد شده نادرست است.',
            ]);
        }

        // مرحله ۲: اگر کاربر تیک ریممبر زده بود، دقیقاً مثل پروژه قبلیت خودمان می‌سازیم
        if ($remember) {
            $this->customizeRememberCookieLifetime(120);
        }

        RateLimiter::clear($this->throttleKey());
    }


    protected function ensureIsNotRateLimited(): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            $seconds = RateLimiter::availableIn($this->throttleKey());

            throw ValidationException::withMessages([
                'throttle' => "تعداد تلاش‌های ناموفق بیش از حد مجاز است. لطفاً <span id='timer'>{$seconds}</span> ثانیه دیگر مجدداً تلاش کنید.",
            ]);
        }
    }
    // unique key for RateLimiter based on ip and phone_number
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('phone_number')) . '|' . $this->ip());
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
}