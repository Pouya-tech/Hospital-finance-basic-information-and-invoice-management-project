@extends('layouts.admin.master')

@section('title', 'ویرایش تخصص: ' . $specialty->name)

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
        <!-- هدر صفحه -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">ویرایش تخصص</h1>
                <p class="text-secondary small mb-0">ویرایش اطلاعات تخصص «{{ $specialty->name }}»</p>
            </div>
            <a href="{{ route('admin.specialties.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                بازگشت به لیست
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('admin.specialties.update', $specialty) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- فیلد نام تخصص --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            نام تخصص <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $specialty->name) }}" placeholder="مثلاً: جراحی عمومی، قلب و عروق"
                            required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- فیلد درصد سهم تخصص --}}
                    <div class="mb-3">
                        <label for="share_percent" class="form-label">
                            درصد سهم پیش‌فرض پزشک <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input type="text" name="share_percent" id="share_percent"
                                class="form-control @error('share_percent') is-invalid @enderror"
                                value="{{ old('share_percent', $specialty->share_percent) }}" placeholder="مثال: 70.00">
                            <span class="input-group-text">٪</span>

                            @error('share_percent')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>
                        @error('share_percent')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <div class="form-text">عددی بین ۰ تا ۱۰۰ (برای درصد اعشاری از نقطه استفاده کنید).</div>

                    </div>
                    {{-- وضعیت فعال/غیرفعال --}}
                    <div class="mb-4">
                        <div class="form-check form-switch custom-switch-rtl">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active"
                                value="1" {{ old('is_active', $specialty->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                تخصص فعال است (امکان انتخاب برای پزشکان جدید)
                            </label>
                        </div>
                        <div class="form-text mt-1 text-muted">
                            در صورت غیرفعال بودن، امکان انتخاب این بخش برای پزشکان جدید وجود نخواهد داشت.
                        </div>
                    </div>
                    {{-- دکمه‌های فرم --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.specialties.index') }}" class="btn btn-light">انصراف</a>
                        <button type="submit" class="btn btn-primary">
                            ذخیره تغییرات
                        </button>
                    </div>
                </form>


            </div>
        </div>
    </div>
@endsection
