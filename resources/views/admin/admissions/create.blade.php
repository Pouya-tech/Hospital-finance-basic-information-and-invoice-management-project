@extends('layouts.admin.master')

@section('title', 'ایجاد پرونده بستری')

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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">ایجاد پرونده بستری</h1>
                <p class="text-secondary small mb-0">
                    اطلاعات پذیرش بیمار را وارد نمایید
                </p>
            </div>

            <a href="{{ route('admin.admissions.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-right"></i>
                <span>بازگشت به فهرست</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.admissions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="patient_id" class="form-label fw-semibold">
                            بیمار <span class="text-danger">*</span>
                        </label>

                        <select name="patient_id" id="patient_id"
                            class="form-select @error('patient_id') is-invalid @enderror">
                            <option value="">انتخاب بیمار</option>

                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->full_name }} — {{ $patient->national_code }}
                                </option>
                            @endforeach
                        </select>

                        @error('patient_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="insurance_id" class="form-label fw-semibold">بیمه پایه</label>

                        <select name="insurance_id" id="insurance_id"
                            class="form-select @error('insurance_id') is-invalid @enderror">
                            <option value="">آزاد / بدون بیمه</option>

                            @foreach ($insurances as $insurance)
                                <option value="{{ $insurance->id }}"
                                    {{ old('insurance_id') == $insurance->id ? 'selected' : '' }}>
                                    {{ $insurance->name }} -   {{ $insurance->coverage_payment}}%
                                </option>
                            @endforeach
                        </select>

                        @error('insurance_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="admission_number" class="form-label fw-semibold">
                            شماره پرونده <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="admission_number" id="admission_number"
                            class="form-control @error('admission_number') is-invalid @enderror"
                            value="{{ old('admission_number') }}" placeholder="مثال: ADM-001" dir="ltr">

                        @error('admission_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="admitted_at" class="form-label fw-semibold">
                            تاریخ    پذیرش <span class="text-danger">*</span>
                        </label>

                        <input type="datetime-local" name="admitted_at" id="admitted_at"
                            class="form-control @error('admitted_at') is-invalid @enderror"
                            value="{{ old('admitted_at') }}">

                        @error('admitted_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">توضیحات</label>

                        <textarea name="description" id="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror" placeholder="توضیحات تکمیلی درباره پذیرش (اختیاری)">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.admissions.index') }}" class="btn btn-light px-4">
                            انصراف
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg ms-1"></i>
                            ثبت پرونده
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
