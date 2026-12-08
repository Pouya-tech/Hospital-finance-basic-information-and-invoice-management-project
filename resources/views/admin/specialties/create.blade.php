@extends('layouts.admin.master')

@section('title', 'افزودن تخصص جدید')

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
        <!-- هدر فرم -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">افزودن تخصص جدید</h1>
                <p class="text-secondary small mb-0">اطلاعات تخصص یا بخش درمانی جدید را وارد نمایید</p>
            </div>
            <a href="{{ route('admin.specialties.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به لیست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.specialties.store') }}" method="POST">
                    @csrf

                    <!-- نام تخصص -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">نام تخصص <span
                                class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                            placeholder="مثال: جراحی عمومی، قلب و عروق">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- درصد سهم تخصص -->
                    <div class="mb-3">
                        <label for="share_percent" class="form-label fw-semibold">درصد سهم پزشک/تخصص (۰ تا ۱۰۰) <span
                                class="text-danger">*</span></label>
                        <div class="input-group">

                            <input type="text" name="share_percent" id="share_percent"
                                class="form-control @error('share_percent') is-invalid @enderror"
                                value="{{ old('share_percent') }}" placeholder="مثال: 70.00">
                            <span class="input-group-text">٪</span>

                            @error('share_percent')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>
                        <small class="text-muted">درصد پیش‌فرض سهم از خدمات برای پزشکان این بخش</small>
                    </div>

                    {{-- وضعیت فعال بودن --}}
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active"
                                value="1" {{ old('is_active', true) ? 'checked' : '' }}>

                            <label class="form-check-label fw-semibold" for="is_active">
                                تخصص فعال باشد
                            </label>
                        </div>

                        <div class="form-text mt-1">
                            در صورت غیرفعال بودن، امکان انتخاب این تخصص برای پزشکان جدید وجود نخواهد داشت.
                        </div>
                    </div>


                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.specialties.index') }}" class="btn btn-light px-4">انصراف</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg ms-1"></i> ثبت تخصص
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
