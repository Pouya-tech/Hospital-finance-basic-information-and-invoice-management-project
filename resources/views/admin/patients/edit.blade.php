@extends('layouts.admin.master')

@section('title', 'ویرایش بیمار: ' . $patient->full_name)

@section('content')
    <div class="row justify-content-center my-3">
        <div class="col-12 col-md-8 col-lg-6">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>خطاهای زیر را برطرف کنید:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <div class="container-fluid py-4" style="max-width: 700px;">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">ویرایش بیمار</h1>
                <p class="text-secondary small mb-0">
                    ویرایش اطلاعات بیمار «{{ $patient->full_name }}»
                </p>
            </div>

            <a href="{{ route('admin.patients.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.patients.update', $patient) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Full Name Field -->
                    <div class="mb-3">
                        <label for="full_name" class="form-label fw-semibold">
                            نام و نام خانوادگی <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="full_name" id="full_name"
                            class="form-control @error('full_name') is-invalid @enderror"
                            value="{{ old('full_name', $patient->full_name) }}"
                            placeholder="مثلاً: علی رضایی" >

                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- National Code Field -->
                    <div class="mb-3">
                        <label for="national_code" class="form-label fw-semibold">
                            کد ملی <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="national_code" id="national_code" dir="ltr"
                            class="form-control text-end @error('national_code') is-invalid @enderror"
                            value="{{ old('national_code', $patient->national_code) }}"
                            placeholder="مثلاً: 0012345678" >

                        @error('national_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Birth Date Field -->
                    <div class="mb-3">
                        <label for="birth_date" class="form-label fw-semibold">
                            تاریخ تولد <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="birth_date" id="birth_date"
                            class="form-control @error('birth_date') is-invalid @enderror"
                            value="{{ old('birth_date', isset($patient) && $patient->birth_date ? Verta::instance($patient->birth_date)->format('Y/m/d') : '') }}"
                            data-jalali-birth-date autocomplete="off">

                        @error('birth_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender Field -->
                    <div class="mb-3">
                        <label for="gender" class="form-label fw-semibold">
                            جنسیت <span class="text-danger">*</span>
                        </label>

                        <select name="gender" id="gender"
                            class="form-select @error('gender') is-invalid @enderror" >
                            <option value="">انتخاب جنسیت...</option>
                            <option value="male"
                                {{ old('gender', $patient->gender) === 'male' ? 'selected' : '' }}>
                                مرد
                            </option>
                            <option value="female"
                                {{ old('gender', $patient->gender) === 'female' ? 'selected' : '' }}>
                                زن
                            </option>
                        </select>

                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone Field -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">شماره تماس</label>

                        <input type="text" name="phone" id="phone" dir="ltr"
                            class="form-control text-end @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $patient->phone) }}"
                            placeholder="09123456789">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address Field -->
                    <div class="mb-4">
                        <label for="address" class="form-label fw-semibold">آدرس</label>

                        <textarea name="address" id="address" rows="3"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="آدرس بیمار را وارد نمایید">{{ old('address', $patient->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Form Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.patients.index') }}" class="btn btn-light">
                            انصراف
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg ms-1"></i>
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
