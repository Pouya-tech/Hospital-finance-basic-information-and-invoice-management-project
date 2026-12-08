<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin.login');
    }

    public function login(LoginRequest $request)
    {
        // احراز هویت در Request انجام میشه (اگه غلط باشه خودش برمی‌گرده با خطا)
        $request->authenticate();

        // بازسازی سشن
        $request->session()->regenerate();

        // هدایت کاربر
        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}