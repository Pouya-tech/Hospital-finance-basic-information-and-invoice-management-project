@extends('layouts.admin.master')

@section('title', 'ویرایش پزشک: ' . $doctor->full_name)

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
                <h1 class="h3 mb-1">ویرایش پزشک</h1>
                <p class="text-secondary small mb-0">ویرایش اطلاعات پزشک «{{ $doctor->full_name }}»</p>
            </div>
            <a href="{{ route('admin.doctors.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                بازگشت به لیست
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Specialty Field -->
                    <div class="mb-3">
                        <label for="specialty_id" class="form-label">
                            تخصص <span class="text-danger">*</span>
                        </label>
                        <select name="specialty_id" id="specialty_id"
                            class="form-select @error('specialty_id') is-invalid @enderror" required>
                            <option value="">انتخاب تخصص...</option>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty->id }}"
                                    {{ old('specialty_id', $doctor->specialty_id) == $specialty->id ? 'selected' : '' }}>
                                    {{ $specialty->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('specialty_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Full Name Field -->
                    <div class="mb-3">
                        <label for="full_name" class="form-label">
                            نام و نام خانوادگی <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="full_name" id="full_name"
                            class="form-control @error('full_name') is-invalid @enderror"
                            value="{{ old('full_name', $doctor->full_name) }}" placeholder="مثلاً: دکتر علی رضایی"
                            required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Medical Code Field -->
                    <div class="mb-3">
                        <label for="medical_code" class="form-label">
                            کد نظام پزشکی <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="medical_code" id="medical_code"
                            class="form-control @error('medical_code') is-invalid @enderror"
                            value="{{ old('medical_code', $doctor->medical_code) }}" placeholder="مثلاً: ۱۲۳۴۵"
                            required>
                        @error('medical_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone Field -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">شماره تماس</label>
                        <input type="text" name="phone" id="phone" dir="ltr"
                            class="form-control text-end @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $doctor->phone) }}" placeholder="09123456789">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Active/Inactive Status -->
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active"
                                name="is_active" value="1"
                                {{ old('is_active', $doctor->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                پزشک فعال است (امکان انتخاب در لیست‌های پذیرش)
                            </label>
                        </div>
                        <div class="form-text mt-1 text-muted">
                            در صورت غیرفعال بودن، پزشک در لیست‌های پذیرش فعال نمایش داده نخواهد شد.
                        </div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-light">انصراف</a>
                        <button type="submit" class="btn btn-primary">
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
