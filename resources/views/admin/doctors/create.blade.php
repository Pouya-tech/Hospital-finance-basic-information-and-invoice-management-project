@extends('layouts.admin.master')

@section('title', 'افزودن پزشک جدید')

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
        <!-- Form header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">افزودن پزشک جدید</h1>
                <p class="text-secondary small mb-0">اطلاعات پزشک جدید را وارد نمایید</p>
            </div>
            <a href="{{ route('admin.doctors.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.doctors.store') }}" method="POST">
                    @csrf

                    <!-- Specialty selection -->
                    <div class="mb-3">
                        <label for="specialty_id" class="form-label fw-semibold">تخصص <span
                                class="text-danger">*</span></label>
                        <select name="specialty_id" id="specialty_id"
                            class="form-select @error('specialty_id') is-invalid @enderror">
                            <option value="">انتخاب تخصص...</option>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty->id }}"
                                    {{ old('specialty_id') == $specialty->id ? 'selected' : '' }}>
                                    {{ $specialty->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('specialty_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Doctor's full name -->
                    <div class="mb-3">
                        <label for="full_name" class="form-label fw-semibold">نام و نام خانوادگی <span
                                class="text-danger">*</span></label>
                        <input type="text" name="full_name" id="full_name"
                            class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name') }}"
                            placeholder="مثال: دکتر علی رضایی">
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Medical license code -->
                    <div class="mb-3">
                        <label for="medical_code" class="form-label fw-semibold">کد نظام پزشکی <span
                                class="text-danger">*</span></label>
                        <input type="text" name="medical_code" id="medical_code"
                            class="form-control @error('medical_code') is-invalid @enderror" value="{{ old('medical_code') }}"
                            placeholder="مثال: ۱۲۳۴۵">
                        @error('medical_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone number -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">شماره تماس</label>
                        <input type="text" name="phone" id="phone" dir="ltr"
                            class="form-control text-end @error('phone') is-invalid @enderror" value="{{ old('phone') }}"
                            placeholder="مثال: 09123456789">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Active status switch --}}
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active"
                                value="1" {{ old('is_active', true) ? 'checked' : '' }}>

                            <label class="form-check-label fw-semibold" for="is_active">
                                پزشک فعال باشد
                            </label>
                        </div>

                        <div class="form-text mt-1">
                            در صورت غیرفعال بودن، پزشک در لیست‌های پذیرش فعال نمایش داده نخواهد شد.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-light px-4">انصراف</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg ms-1"></i> ثبت پزشک
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
