@extends('layouts.admin.master')

@section('title', 'ویرایش بیمه: ' . $insurance->name)

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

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
                <h1 class="h3 mb-1">ویرایش بیمه</h1>
                <p class="text-secondary small mb-0">
                    ویرایش اطلاعات بیمه «{{ $insurance->name }}»
                </p>
            </div>

            <a href="{{ route('admin.insurances.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.insurances.update', $insurance) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Insurance Name Field -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            نام بیمه <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $insurance->name) }}" placeholder="مثال: بیمه تأمین اجتماعی" required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Coverage Payment Field -->
                    <div class="mb-3">
                        <label for="coverage_payment" class="form-label fw-semibold">
                            میزان پوشش <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input type="text" name="coverage_payment" id="coverage_payment"
                                class="form-control @error('coverage_payment') is-invalid @enderror"
                                value="{{ old('coverage_payment', $insurance->coverage_payment) }}" placeholder="مثال: 80">
                            <span class="input-group-text">درصد</span>
                        </div>

                        @error('coverage_payment')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            توضیحات
                        </label>

                        <textarea name="description" id="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror" placeholder="توضیحات مربوط به بیمه را وارد کنید...">{{ old('description', $insurance->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Active/Inactive Status -->
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active"
                                value="1" {{ old('is_active', $insurance->is_active) ? 'checked' : '' }}>

                            <label class="form-check-label fw-semibold" for="is_active">
                                بیمه فعال است
                            </label>
                        </div>

                        <div class="form-text mt-1 text-muted">
                            در صورت غیرفعال بودن، بیمه در فهرست بیمه‌های قابل انتخاب نمایش داده نخواهد شد.
                        </div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.insurances.index') }}" class="btn btn-light px-4">
                            انصراف
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg ms-1"></i>
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
