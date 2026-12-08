@extends('layouts.admin.master')

@section('title', 'جزئیات پرونده')

@push('styles')
    @vite('resources/css/admissions-show.css')
@endpush

@section('content')
    @php
        $status = $admission->status;

        $statusLabel = match ($status) {
            'admitted', 'open' => 'بستری',
            'discharged' => 'ترخیص‌شده',
            'cancelled' => 'لغوشده',
            default => $status ?: 'نامشخص',
        };

        $statusClass = match ($status) {
            'admitted', 'open' => 'text-bg-primary',
            'discharged' => 'text-bg-success',
            'cancelled' => 'text-bg-danger',
            default => 'text-bg-secondary',
        };

        $currency = fn($amount) => number_format((float) ($amount ?? 0)) . ' تومان';
    @endphp

    <div class="admission-show container-fluid py-4" dir="rtl">
        {{-- discharged_at date cant get registred befor admission_at date --}}
        <div class="row justify-content-center my-3">
            <div class="col-12 col-md-8 col-lg-6">
                @error('discharged_at')
                    {{-- اگر می‌خواهی فقط و فقط وقتی پیام بعد از پذیرش است آلرت نمایش داده شود --}}
                    @if (str_contains($message, 'قبل از تاریخ پذیرش'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill ms-2"></i>
                            {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                        </div>
                    @endif
                @enderror
            </div>
        </div>
        {{-- cant discharge the patient without registering a surgeryDoctor --}}
        <div class="row justify-content-center my-3">
            <div class="col-12 col-md-8 col-lg-6">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill ms-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                    </div>
                @endif
            </div>
        </div>


        <!-- Session Message -->
        <div class="row justify-content-center my-3">
            <div class="col-12 col-md-8 col-lg-6">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert"
                        style="background-color: rgba(25, 135, 84, 0.15); color: #2ecc71; border-right: 4px solid #2ecc71 !important;">
                        <i class="bi bi-check-circle-fill ms-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
        </div>
        {{-- سربرگ پرونده --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h1 class="h3 fw-bold mb-0">
                        پرونده {{ $admission->admission_number }}
                    </h1>
                    <span class="badge rounded-pill {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <p class="text-muted mb-0">
                    بیمار: {{ $admission->patient?->full_name ?? ($admission->patient?->name ?? 'نام بیمار ثبت نشده') }}
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.admissions.edit', $admission) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-square ms-1"></i>
                    ویرایش
                </a>

                <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-return-right ms-1"></i>
                    بازگشت
                </a>
            </div>
        </div>

        {{-- اطلاعات پرونده، پیش‌نمایش مالی و عملیات --}}
        <div class="row g-4 mb-4">

            {{-- اطلاعات پرونده --}}
            <div class="col-12 col-xl-4">
                <section class="card admission-card h-100">
                    <div class="card-header">
                        <h2 class="h6 fw-bold mb-0">اطلاعات پرونده</h2>
                    </div>

                    <div class="card-body">
                        <dl class="admission-details mb-0">
                            <div class="detail-row">
                                <dt>بیمار</dt>
                                <dd>
                                    {{ $admission->patient?->full_name ?? ($admission->patient?->name ?? '—') }}
                                </dd>
                            </div>

                            <div class="detail-row">
                                <dt>کد ملی</dt>
                                <dd>{{ $admission->patient?->national_code ?? '—' }}</dd>
                            </div>

                            <div class="detail-row">
                                <dt>بیمه پایه</dt>
                                <dd>
                                    {{ $admission->insurance?->name ?? ($admission->insurance?->title ?? 'آزاد') }}
                                </dd>
                            </div>

                            <div class="detail-row">
                                <dt>تاریخ پذیرش</dt>
                                <dd dir="ltr">
                                    {{ $admission->admitted_at_jalalie ?? '—' }}
                                </dd>
                            </div>

                            <div class="detail-row">
                                <dt>تاریخ ترخیص</dt>
                                <dd dir="ltr">
                                    {{ $admission->discharged_at_jalalie ?? '—' }}
                                </dd>
                            </div>

                            <div class="detail-row">
                                <dt>وضعیت</dt>
                                <dd>
                                    <span class="badge rounded-pill {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </dd>
                            </div>

                            @if (!empty($admission->description))
                                <div class="detail-row detail-row-column">
                                    <dt>توضیحات</dt>
                                    <dd>{{ $admission->description }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </section>
            </div>

            @php
                $surgeriesTotal = $admissionSurgeries->sum(fn($surgery) => (float) $surgery->base_price);

                $coveredSurgeriesTotal = $admissionSurgeries
                    ->filter(fn($surgery) => (bool) $surgery->is_covered_by_insurance)
                    ->sum(fn($surgery) => (float) $surgery->base_price);

                $totalAmount = (float) $admission->total_services_cost + $surgeriesTotal;

                // فقط خدماتِ مشمول + جراحی‌های مشمول
                $coveredAmount = (float) $admission->total_services_cost + $coveredSurgeriesTotal;

                $coveragePercent = (float) ($admission->insurance?->coverage_payment ?? 0);

                $insuranceShare = round(($coveredAmount * $coveragePercent) / 100);

                $patientShare = $totalAmount - (float) $admission->insurance_share;
            @endphp

            {{-- @foreach ($admissionSurgeries as $surgery)
    <div>
        {{ $surgery->title }} -
        مقدار بیمه:
        {{ var_export($surgery->is_covered_by_insurance, true) }}
    </div>
@endforeach --}}


            {{-- پیش‌نمایش مالی --}}
            <div class="col-12 col-xl-4">
                <section class="card admission-card h-100">
                    <div class="card-header">
                        <h2 class="h6 fw-bold mb-0">پیش‌نمایش مالی</h2>
                    </div>

                    <div class="card-body">
                        <div class="finance-row">
                            <span>جمع خدمات</span>
                            <strong>{{ number_format($admission->total_services_cost) }}</strong>
                        </div>

                        <div class="finance-row">
                            <span>جمع جراحی‌ها</span>
                            <strong>{{ $currency($surgeriesTotal) }}</strong>
                        </div>


                        <div class="finance-row finance-row-total">
                            <span>مبلغ کل:</span>
                            <strong>{{ $currency($totalAmount) }}</strong>
                        </div>

                        <div class="finance-row">
                            <span>مشمول بیمه</span>
                            <strong>{{ $currency($coveredAmount) }}</strong>
                        </div>

                        <div class="finance-row">
                            <span>سهم بیمه</span>
                            <strong>{{ $currency($insuranceShare) }}</strong>
                        </div>

                        <div class="finance-row finance-row-patient">
                            <span>سهم بیمار</span>
                            <strong>{{ $currency($patientShare) }}</strong>
                        </div>


                        <p class="small text-muted mt-3 mb-0">
                            مبالغ این بخش پیش‌نمایش هستند و بر اساس اطلاعات مالی پرونده محاسبه می‌شوند.
                        </p>
                    </div>
                </section>
            </div>

            {{-- عملیات پرونده --}}
            <div class="col-12 col-xl-4">
                <section class="card admission-card h-100">
                    <div class="card-header">
                        <h2 class="h6 fw-bold mb-0">عملیات پرونده</h2>
                    </div>

                    <div class="card-body d-flex flex-column gap-3">
                        {{-- ۱. حالت بستری بودن: نمایش فرم ترخیص --}}
                        @if (empty($admission->discharged_at) && in_array($admission->status, ['admitted', 'open']))
                            <form action="{{ route('admin.admissions.discharge', $admission) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <label for="discharged_at" class="form-label">تاریخ ترخیص</label>
                                <input type="date" name="discharged_at" id="discharged_at" class="form-control mb-3"
                                    value="{{ old('discharged_at', now()->format('Y-m-d')) }}" required>

                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="bi bi-box-arrow-right ms-1"></i>
                                    ترخیص بیمار
                                </button>
                            </form>
                            @if ($admissionServices->isEmpty() && $admissionSurgeries->isEmpty())
                                <form action="{{ route('admin.admissions.destroy', $admission) }}" method="POST"
                                    onsubmit="return confirm('آیا از حذف این پرونده اطمینان دارید؟');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="bi bi-trash ms-1"></i>
                                        حذف پرونده
                                    </button>
                                </form>
                            @endif

                        @endif

                        {{-- ۲. حالت ترخیص‌شده --}}
                        @if ($admission->status === 'discharged')
                            {{-- اگر صورتحساب صادر نشده باشد --}}
                            @if (!$admission->invoice)
                                <form action="{{ route('admin.admissions.reopen', $admission) }}" method="POST"
                                    class="d-grid mb-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary"
                                        onclick="return confirm('آیا از بازکردن مجدد این پرونده اطمینان دارید؟')">
                                        <i class="bi bi-arrow-counterclockwise ms-1"></i>
                                        بازکردن مجدد پرونده
                                    </button>
                                </form>

                                <form action="{{ route('admin.admissions.invoice.store', $admission) }}" method="POST"
                                    class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-success"
                                        onclick="return confirm('آیا از صدور صورتحساب نهایی برای این پرونده اطمینان دارید؟')">
                                        <i class="bi bi-receipt ms-1"></i>
                                        صدور صورتحساب نهایی
                                    </button>
                                </form>
                            @else
                                {{-- اگر صورتحساب قبلاً صادر شده باشد --}}
                                <a href="{{ route('admin.invoices.show', $admission->invoice) }}"
                                    class="btn btn-success d-grid">
                                    <span>
                                        <i class="bi bi-eye ms-1"></i>
                                        مشاهده صورتحساب ({{ $admission->invoice->invoice_number }})
                                    </span>
                                </a>
                            @endif
                        @endif

                        <form action="{{ route('admin.admissions.destroy', $admission) }}" method="POST"
                            data-confirm-delete>
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </section>
            </div>

        </div>

        {{-- available services --}}
        <section class="card admission-card mb-4">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0">خدمات ثبت‌شده</h2>
            </div>

            <div class="table-responsive">
                <table class="table admission-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>خدمت</th>
                            <th class="text-center">تعداد</th>
                            <th class="text-end">مبلغ واحد</th>
                            <th class="text-end">مبلغ کل</th>
                            <th class="text-end">مشمول بیمه</th>
                            <th class="text-end">عملیات</th>

                        </tr>
                    </thead>

                    <tbody>
                        @forelse (($admissionServices ?? collect()) as $admissionService)
                            <tr>
                                <td>
                                    {{ $admissionService->service?->title ?? '—' }}
                                    @if ($admissionService->service?->code)
                                        <small class="text-muted">
                                            ({{ $admissionService->service->code }})
                                        </small>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ $admissionService->quantity }}
                                </td>

                                <td class="text-end">
                                    {{ $currency($admissionService->unit_price) }}
                                </td>

                                <td class="text-end">
                                    {{ $currency($admissionService->total_price) }}
                                </td>

                                <td class="text-center">بله</td>

                                <td class="text-center">
                                    @if ($admission->status !== 'discharged')
                                        <form
                                            action="{{ route('admin.admissions.services.destroy', [
                                                'admission' => $admission->id,
                                                'admissionService' => $admissionService->id,
                                            ]) }}"
                                            method="POST"
                                            onsubmit="return confirm('آیا از حذف این خدمت اطمینان دارید؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                حذف
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    خدمتی برای این پرونده ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            @if ($admission->status !== 'discharged' && !empty($services))

                <div class="card-body border-top">
                    <h3 class="h6 fw-bold mb-3">افزودن خدمت</h3>

                    <form action="{{ route('admin.admissions.services.store', $admission) }}" method="POST"
                        class="row g-3 align-items-end">

                        @csrf

                        <div class="col-12 col-md-5">
                            <label for="service_id" class="form-label">خدمت</label>
                            <select name="service_id" id="service_id" class="form-select" required>
                                <option value="">انتخاب خدمت...</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->title }} ({{ number_format($service->base_price) }} تومان)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <label for="quantity" class="form-label">تعداد</label>
                            <input type="number" min="1" max="100" name="quantity" id="quantity"
                                class="form-control" value="{{ old('quantity', 1) }}" required>
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="performed_at" class="form-label">تاریخ انجام خدمت</label>
                            <input type="date" name="performed_at" id="performed_at" class="form-control"
                                value="{{ old('performed_at', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-12 col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-lg ms-1"></i>
                                افزودن
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </section>


        {{-- بخش جراحی‌ها و پزشکان مشارکت‌کننده --}}
        <section class="card admission-card mb-4 surgery-section">
            <div class="card-header border-0 pb-3">
                <h2 class="h6 fw-bold mb-0">جراحی‌ها و پزشکان مشارکت‌کننده</h2>
            </div>

            <div class="card-body">
                {{-- لیست جراحی‌های پرونده --}}
                @forelse ($admissionSurgeries as $surgery)
                    {{-- <pre>
                    عنوان: {{ $surgery->title }}
                    مشمول بیمه: {{ var_export($surgery->is_covered_by_insurance, true) }}
                    مبلغ مبنا: {{ $surgery->base_price }}
                    </pre> --}}

                    <div class="surgery-card-box border rounded p-3 mb-4 shadow-sm">
                        {{-- هدر جراحی: عنوان، تاریخ، بیمه، مبلغ مبنا و دکمه حذف جراحی --}}
                        <div
                            class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom surgery-header">
                            <div class="d-flex align-items-center gap-3">
                                <span class="fw-bold fs-6 surgery-title">{{ $surgery->title }}</span>
                                <span class="text-muted small" dir="ltr">
                                    {{ $surgery->surgeried_at?->format('Y/m/d') ?? $surgery->surgeried_at }}
                                </span>
                                <span
                                    class="badge {{ $surgery->is_covered_by_insurance ? 'badge-insurance-active' : 'badge-insurance-inactive' }}">
                                    {{ $surgery->is_covered_by_insurance ? 'مشمول بیمه' : 'خارج از شمول بیمه' }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="fw-semibold surgery-price">مبلغ مبنا:
                                    {{ number_format($surgery->base_price) }} تومان</span>
                                @if ($admission->status !== 'discharged')
                                    <form action="{{ route('admin.surgeries.destroy', $surgery) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('آیا از حذف این جراحی اطمینان دارید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger py-0 px-2">حذف
                                            جراحی</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- جدول پزشکان مشارکت‌کننده در این جراحی --}}
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm align-middle mb-2 surgery-doctors-table">
                                <thead class="small border-bottom">
                                    <tr>
                                        <th>پزشک</th>
                                        <th>تخصص</th>
                                        <th class="text-center">درصد سهم</th>
                                        <th class="text-end">مبلغ سهم</th>
                                        @if ($admission->status !== 'discharged')
                                            <th class="text-center" style="width: 60px;">عملیات</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $totalDoctorPercent = 0;
                                        $totalDoctorAmount = 0;
                                    @endphp
                                    @forelse ($surgery->surgeryDoctors as $item)
                                        @php
                                            $totalDoctorPercent += $item->share_percent;
                                            $totalDoctorAmount += $item->share_amount;
                                        @endphp
                                        <tr>
                                            <td class="fw-medium doctor-name">{{ $item->doctor?->full_name }}</td>
                                            <td class="doctor-specialty">{{ $item->doctor?->specialty?->name ?? '—' }}
                                            </td>
                                            <td class="text-center percent-col">{{ (float) $item->share_percent }}٪</td>
                                            <td class="text-end fw-semibold amount-col">
                                                {{ number_format($item->share_amount) }} تومان</td>
                                            @if ($admission->status !== 'discharged')
                                                <td class="text-center">
                                                    <form
                                                        action="{{ route('admin.surgeries.doctors.destroy', [$surgery, $item]) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-link text-danger p-0 text-decoration-none small">حذف</button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $admission->status !== 'discharged' ? 5 : 4 }}"
                                                class="text-center text-muted py-3 small">
                                                هنوز پزشکی برای این جراحی ثبت نشده است.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="border-top small fw-bold">
                                    <tr>
                                        <td colspan="2">جمع سهم پزشکان</td>
                                        <td class="text-center">{{ (float) $totalDoctorPercent }}٪</td>
                                        <td class="text-end">{{ number_format($totalDoctorAmount) }} تومان</td>
                                        @if ($admission->status !== 'discharged')
                                            <td></td>
                                        @endif
                                    </tr>
                                    <tr class="hospital-share-row">
                                        <td colspan="2">سهم بیمارستان (خودکار)</td>
                                        <td class="text-center">{{ (float) (100 - $totalDoctorPercent) }}٪</td>
                                        <td class="text-end">{{ number_format($surgery->hospital_share) }} تومان</td>
                                        @if ($admission->status !== 'discharged')
                                            <td></td>
                                        @endif
                                    </tr>
                                    <tr class="hospital-share-row">
                                        <td colspan="{{ $admission->status !== 'discharged' ? 5 : 4 }}">
                                            توضیحات جراحی :
                                            {{ $surgery->description ?: '—' }}
                                        </td>
                                    </tr>


                                </tfoot>
                            </table>
                        </div>

                        {{-- فرم افزودن پزشک به همین جراحی --}}
                        @if ($admission->status !== 'discharged')
                            @php
                                $showDoctorError =
                                    $errors->has('doctor_id') && (string) old('surgery_id') === (string) $surgery->id;
                            @endphp

                            <div class="mt-3 pt-2 border-top add-doctor-box">
                                <div class="small text-muted mb-2">
                                    افزودن پزشک (تخصص و درصد سهم خودکار از اطلاعات تخصص خوانده می‌شود)
                                </div>

                                <form action="{{ route('admin.surgeries.doctors.store', $surgery) }}" method="POST"
                                    class="row g-2 align-items-center">
                                    @csrf

                                    <input type="hidden" name="surgery_id" value="{{ $surgery->id }}">

                                    <div class="col-md-5 col-sm-8">
                                        <select name="doctor_id"
                                            class="form-select form-select-sm {{ $showDoctorError ? 'is-invalid' : '' }}">
                                            <option value="">— انتخاب پزشک —</option>

                                            @foreach ($doctors as $doctor)
                                                <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                                                    {{ $doctor->full_name }} — {{ $doctor->specialty?->name }}
                                                    ({{ (float) ($doctor->specialty?->share_percent ?? 0) }}٪)
                                                </option>
                                            @endforeach
                                        </select>

                                        @if ($showDoctorError)
                                            <div class="invalid-feedback d-block">
                                                {{ $errors->first('doctor_id') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary btn-sm px-3">
                                            افزودن پزشک
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-muted py-3">
                        جراحی‌ای برای این پرونده ثبت نشده است.
                    </div>
                @endforelse

                {{-- فرم ثبت جراحی جدید --}}
                @if ($admission->status !== 'discharged')
                    <hr class="my-4 text-muted opacity-25">

                    <h3 class="h6 fw-bold mb-4">ثبت جراحی جدید</h3>

                    <form action="{{ route('admin.admissions.surgeries.store', $admission) }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="title" class="form-label">
                                    عنوان جراحی <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    placeholder="مثال: تعویض مفصل زانو" value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="surgeried_at" class="form-label">
                                    تاریخ جراحی <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="surgeried_at" id="surgeried_at"
                                    class="form-control @error('surgeried_at') is-invalid @enderror"
                                    value="{{ old('surgeried_at', now()->format('Y-m-d')) }}" required>
                                @error('surgeried_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="base_price_display" class="form-label">
                                    مبلغ مبنا (تومان) <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="base_price_display"
                                    class="form-control @error('base_price') is-invalid @enderror"
                                    placeholder="مثال: 60,000,000"
                                    value="{{ old('base_price') ? number_format((int) old('base_price')) : '' }}"
                                    inputmode="numeric" autocomplete="off">

                                <input type="hidden" name="base_price" id="base_price"
                                    value="{{ old('base_price') }}">

                                @error('base_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <label for="description" class="form-label">توضیحات</label>
                                <textarea name="description" id="description" rows="2"
                                    class="form-control @error('description') is-invalid @enderror" placeholder="توضیحات اختیاری...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="form-check form-switch d-flex align-items-center gap-2 ps-0">
                                    <label class="form-check-label fw-semibold cursor-pointer mb-0"
                                        for="is_covered_by_insurance">
                                        مبلغ این جراحی مشمول بیمه است
                                    </label>
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                        id="is_covered_by_insurance" name="is_covered_by_insurance" value="1"
                                        {{ old('is_covered_by_insurance') ? 'checked' : '' }}>
                                </div>
                                <div class="form-text text-muted small mt-1">
                                    به‌صورت پیش‌فرض جراحی از شمول بیمه خارج است (مطابق سناریوی آزمون).
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-plus-lg ms-1"></i>
                                    ثبت جراحی
                                </button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </section>





    </div>
@endsection
