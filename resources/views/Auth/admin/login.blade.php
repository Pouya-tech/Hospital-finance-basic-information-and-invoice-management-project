@extends('layouts.guest.master')

@section('title', 'ورود به سامانه مدیریت مالی بیمارستان')

@push('styles')
    @vite('resources/css/login.css')
@endpush

@section('content')
    <main class="login-box mx-auto" style="max-width: 420px; padding: 2rem 0;">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill ms-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- failed attempts error show start --}}
        @error('throttle')
            <div class="alert alert-danger mb-3 shadow-sm border-0" id="throttle-alert">
                <i class="bi bi-exclamation-triangle-fill ms-2"></i> {!! $message !!}
            </div>
        @enderror
        {{-- failed attempts error show end --}}

        <div class="card card-outline card-primary shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header text-center py-4 border-0">
                <a href="#" class="text-decoration-none d-flex flex-column align-items-center gap-2">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="bi bi-hospital-fill"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">سامانه مدیریت مالی و تسویه حساب بیمارستان</h4>
                    </div>
                </a>
            </div>
            
            <div class="card-body login-card-body p-4 pt-0">
                <p class="login-box-msg text-center mb-4 small">لطفاً جهت ورود به نل کاربری مشخصات خود را وارد کنید</p>

                <form action="{{ route('admin.login.post') }}" method="POST">
                    @csrf
                    
                    {{-- phone_number input field start --}}
                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                class="form-control @error('phone') is-invalid @enderror" placeholder="0912..." autofocus />
                            <label for="phone">شماره تلفن همراه</label>
                        </div>
                        <div class="input-group-text">
                            <span class="bi bi-telephone"></span>
                        </div>
                        @error('phone')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- phone_number input field end --}}

                    {{-- password input field start --}}
                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input id="loginPassword" type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Password" />
                            <label for="loginPassword">رمز عبور</label>
                        </div>

                        <button type="button" id="togglePassword" class="input-group-text border-0" title="نمایش/پنهان‌سازی رمز">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- password input field end --}}

                    <!--begin::Row-->
                    <div class="row align-items-center mb-4">
                        <div class="col-7">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" />
                                <label class="form-check-label small" for="rememberMe"> مرا به خاطر بسپار </label>
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary py-2 fw-semibold">ورود به پنل</button>
                            </div>
                        </div>
                    </div>
                    <!--end::Row-->
                </form>

                <div class="border-top pt-3 text-center d-flex flex-column gap-2">
                    <p class="mb-1">
                        <a href="#" class="text-decoration-none small">رمز عبور خود را فراموش کرده‌ام؟</a>
                    </p>
                    <p class="mb-0 small">
                        پشتیبانی سیستم: داخلی ۱۰۴ (فنی و مالی)
                    </p>
                </div>
            </div>
            <!-- /.login-card-body -->
        </div>
    </main>
@endsection
