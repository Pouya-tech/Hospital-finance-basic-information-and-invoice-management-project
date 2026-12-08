@extends('layouts.admin.master')

@section('title', 'افزودن خدمت جدید')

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
                <h1 class="h3 mb-1">افزودن خدمت جدید</h1>
                <p class="text-secondary small mb-0">اطلاعات خدمت جدید را وارد نمایید</p>
            </div>

            <a href="{{ route('admin.services.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.services.store') }}" method="POST">
                    @csrf

                    <!-- Service title -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            عنوان خدمت <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" id="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" placeholder="مثال: ویزیت پزشک">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Service code -->
                    <div class="mb-3">
                        <label for="code" class="form-label fw-semibold">
                            کد خدمت <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="code" id="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}" placeholder="مثال: SRV-001" dir="ltr">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Base price -->
                    <div class="mb-3">
                        <label for="base_price" class="form-label fw-semibold">
                            تعرفه پایه <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" name="base_price" id="base_price"
                                class="form-control @error('base_price') is-invalid @enderror"
                                value="{{ old('base_price') }}" min="0" step="1"
                                placeholder="مثال: 250000">
                            <span class="input-group-text">تومان</span>
                            @error('base_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">توضیحات</label>
                        <textarea name="description" id="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="توضیحات تکمیلی درباره خدمت (اختیاری)">{{ old('description') }}</textarea>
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
                                خدمت فعال باشد
                            </label>
                        </div>

                        <div class="form-text mt-1">
                            در صورت غیرفعال بودن، این خدمت در فهرست خدمات قابل انتخاب نمایش داده نخواهد شد.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-light px-4">انصراف</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg ms-1"></i> ثبت خدمت
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
