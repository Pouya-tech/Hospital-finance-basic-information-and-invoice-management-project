@extends('layouts.admin.master')

@section('title', 'ویرایش پروفایل')

@section('content')
    <main class="app-main profile-edit-page">

        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">ویرایش پروفایل</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">داشبورد</a></li>
                            <li class="breadcrumb-item active" aria-current="page">ویرایش پروفایل</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                {{-- @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif --}}
                {{-- پیام موفقیت عمومی --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-4">

                    <!-- Right / Main Section: Personal Information & Settings -->
                    <div class="col-lg-8">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-header">
                                <h5 class="card-title m-0">اطلاعات اولیه</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.profile.update') }}" method="POST" class="row g-3">
                                    @csrf
                                    @method('PATCH')

                                    {{-- نام و نام خانوادگی --}}
                                    <div class="col-md-6">
                                        <label for="full_name" class="form-label">نام و نام خانوادگی *</label>

                                        <input type="text" id="full_name" name="full_name"
                                            class="form-control @error('full_name') is-invalid @enderror"
                                            value="{{ old('full_name', auth()->user()->full_name) }}" autocomplete="name"
                                            required>

                                        @error('full_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- شماره موبایل --}}
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">شماره موبایل *</label>

                                        <input type="text" id="phone" name="phone"
                                            class="form-control text-start @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', auth()->user()->phone) }}" dir="ltr"
                                            autocomplete="tel" required>

                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- ایمیل، در صورت نیاز --}}
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">ایمیل</label>

                                        <input type="email" id="email" name="email"
                                            class="form-control text-start @error('email') is-invalid @enderror"
                                            value="{{ old('email', auth()->user()->email) }}" dir="ltr"
                                            autocomplete="email">

                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-warning text-dark px-4 fw-semibold">
                                            به‌روزرسانی
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    <!-- Left Section: Change Password -->
                    <div class="col-lg-4">
                        <div class="card card-secondary card-outline mb-4">
                            <div class="card-header">
                                <h5 class="card-title m-0">تغییر کلمه عبور</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.profile.password.update') }}" method="POST" class="row g-3">
                                    @csrf
                                    @method('PUT')

                                    {{-- کلمه عبور فعلی --}}
                                    <div class="col-12">
                                        <label class="form-label">کلمه عبور فعلی *</label>
                                        <input type="password"
                                            class="form-control @error('current_password') is-invalid @enderror"
                                            name="current_password" required>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- کلمه عبور جدید --}}
                                    <div class="col-12">
                                        <label class="form-label">کلمه عبور جدید *</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                            name="password" required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- تکرار کلمه عبور جدید --}}
                                    <div class="col-12">
                                        <label class="form-label">تکرار کلمه عبور جدید *</label>
                                        <input type="password" class="form-control" name="password_confirmation" required>
                                    </div>

                                    <div class="col-12 mt-4 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary px-3">تغییر کلمه عبور</button>
                                        <button type="reset" class="btn btn-outline-secondary px-3">انصراف</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!--end::App Content-->
    </main>
@endsection
