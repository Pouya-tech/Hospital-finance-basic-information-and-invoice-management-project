@extends('layouts.admin.master')

@section('title', 'افزودن بیمه جدید')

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
        <!-- Form header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">افزودن بیمه جدید</h1>
                <p class="text-secondary small mb-0">اطلاعات بیمه جدید را وارد نمایید</p>
            </div>

            <a href="{{ route('admin.insurances.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.insurances.store') }}" method="POST">
                    @csrf

                    <!-- Insurance name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            نام بیمه <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                            placeholder="مثال: بیمه تأمین اجتماعی">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Coverage payment -->
                    <div class="mb-3">
                        <label for="coverage_payment" class="form-label fw-semibold">
                            میزان پوشش <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input type="text" name="coverage_payment" id="coverage_payment"
                                class="form-control @error('coverage_payment') is-invalid @enderror"
                                value="{{ old('coverage_payment') }}" placeholder="مثال: 80">

                            <span class="input-group-text">درصد</span>
                        </div>

                        @error('coverage_payment')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">توضیحات (<span
                                style="color: red">اختیاری</span>)</label>

                        <textarea name="description" id="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror" placeholder="توضیحات مربوط به بیمه را وارد کنید...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Active status switch -->
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active"
                                value="1" {{ old('is_active', true) ? 'checked' : '' }}>

                            <label class="form-check-label fw-semibold" for="is_active">
                                بیمه فعال باشد
                            </label>
                        </div>

                        <div class="form-text mt-1">
                            در صورت غیرفعال بودن، این بیمه در فهرست بیمه‌های قابل انتخاب نمایش داده نخواهد شد.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.insurances.index') }}" class="btn btn-light px-4">
                            انصراف
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg ms-1"></i>
                            ثبت بیمه
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
