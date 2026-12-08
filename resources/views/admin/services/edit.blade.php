@extends('layouts.admin.master')

@section('title', 'ویرایش خدمت: ' . $service->title)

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
                <h1 class="h3 mb-1">ویرایش خدمت</h1>
                <p class="text-secondary small mb-0">ویرایش اطلاعات خدمت «{{ $service->title }}»</p>
            </div>

            <a href="{{ route('admin.services.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                بازگشت به لیست
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.services.update', $service) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Title Field -->
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            عنوان خدمت <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" id="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $service->title) }}" placeholder="مثلاً: ویزیت پزشک" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Code Field -->
                    <div class="mb-3">
                        <label for="code" class="form-label">
                            کد خدمت <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="code" id="code" dir="ltr"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code', $service->code) }}" placeholder="SRV-001" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Base Price Field -->
                    <div class="mb-3">
                        <label for="base_price" class="form-label">
                            تعرفه پایه <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" name="base_price" id="base_price" min="0" step="1"
                                class="form-control @error('base_price') is-invalid @enderror"
                                value="{{ old('base_price', $service->base_price) }}" placeholder="250000" required>
                            <span class="input-group-text">تومان</span>
                            @error('base_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div class="mb-3">
                        <label for="description" class="form-label">توضیحات</label>
                        <textarea name="description" id="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="توضیحات تکمیلی درباره خدمت (اختیاری)">{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Active/Inactive Status -->
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active"
                                name="is_active" value="1"
                                {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                خدمت فعال است (قابل انتخاب در فاکتورها)
                            </label>
                        </div>
                        <div class="form-text mt-1 text-muted">
                            در صورت غیرفعال بودن، این خدمت در فهرست خدمات قابل انتخاب نمایش داده نخواهد شد.
                        </div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-light">انصراف</a>
                        <button type="submit" class="btn btn-primary">
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
