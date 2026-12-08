@extends('layouts.admin.master')

@section('title', 'صورتحساب بیمار ' . $invoice->invoice_number)

@section('content')
    @php
        $currency = fn($amount) => number_format((float) ($amount ?? 0)) . ' ریال';

        $statusBadge = match ($invoice->status) {
            'paid' => ['class' => 'text-bg-success', 'label' => 'تسویه‌شده'],
            'partial' => ['class' => 'text-bg-warning', 'label' => 'پرداخت جزئی'],
            default => ['class' => 'text-bg-danger', 'label' => 'پرداخت‌نشده'],
        };

        $totalPaid = $invoice->paidAmount();
        $remaining = $invoice->remainingAmount();
        $totalCost = (float) $invoice->services_total + (float) $invoice->surgery_total;
    @endphp

    <div class="invoice-show container-fluid py-4" dir="rtl">

        {{-- پیام‌های سیستم --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert"
                style="background-color: rgba(25, 135, 84, 0.15); color: #2ecc71; border-right: 4px solid #2ecc71 !important;">
                <i class="bi bi-check-circle-fill ms-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill ms-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- نوار ابزار و عنوان بالای صفحه --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">صورتحساب {{ $invoice->invoice_number }}</h1>
                <span class="text-muted small">
                    پرونده مربوطه:
                    <a href="{{ route('admin.admissions.show', $invoice->admission) }}"
                        class="text-decoration-none fw-semibold">
                        {{ $invoice->admission->admission_number }}
                    </a>
                </span>
            </div>
            <div class="btn-group shadow-sm" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer ms-1"></i> چاپ
                </button>
                <a href="{{ route('admin.admissions.show', $invoice->admission) }}"
                    class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-folder2-open ms-1"></i> پرونده
                </a>
                <a href="{{ route('admin.admissions.show', $invoice->admission) }}"
                    class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-return-right ms-1"></i> بازگشت
                </a>
            </div>
        </div>

        {{-- دو کارت مستقل و منظم: مشخصات و خلاصه مالی --}}
        <div class="row g-4 mb-4">

            {{-- کارت اول: مشخصات پرونده و صورتحساب --}}
            <div class="col-12 col-lg-6">
                <div class="card invoice-card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-bold">
                            <i class="bi bi-info-circle text-primary ms-1"></i> مشخصات صورتحساب و بیمار
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="invoice-info-list">
                            <div class="invoice-info-row">
                                <span class="item-label">شماره صورتحساب</span>
                                <span class="item-value font-monospace">{{ $invoice->invoice_number }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">تاریخ صدور</span>
                                <span class="item-value"
                                    dir="ltr">{{ $invoice->issued_at?->format('Y/m/d') ?? $invoice->created_at->format('Y/m/d') }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">نام بیمار</span>
                                <span
                                    class="item-value">{{ $invoice->admission->patient?->full_name ?? ($invoice->admission->patient?->name ?? '—') }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">کد ملی بیمار</span>
                                <span
                                    class="item-value font-monospace">{{ $invoice->admission->patient?->national_code ?? '—' }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">شماره پرونده</span>
                                <a href="{{ route('admin.admissions.show', $invoice->admission) }}"
                                    class="item-value text-decoration-none">
                                    {{ $invoice->admission->admission_number }}
                                </a>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">دوره بستری</span>
                                <span class="item-value" dir="ltr">
                                    {{ $invoice->admission->admitted_at_jalalie ?? $invoice->admission->admitted_at }}
                                    تا
                                    {{ $invoice->admission->discharged_at_jalalie ?? ($invoice->admission->discharged_at ?? '—') }}
                                </span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">وضعیت بیمه</span>
                                <span class="item-value">
                                    {{ $invoice->admission->insurance?->name ?? 'آزاد' }}
                                    <span
                                        class="text-muted small">({{ (float) ($invoice->admission->insurance?->coverage_payment ?? 0) }}٪)</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- کارت دوم: خلاصه مالی و محاسبات --}}
            <div class="col-12 col-lg-6">
                <div class="card invoice-card h-100">
                    <div class="card-header">
                        <span class="fw-bold">
                            <i class="bi bi-wallet2 text-success ms-1"></i> وضعیت مالی و محاسبات
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="invoice-info-list">
                            <div class="invoice-info-row">
                                <span class="item-label">وضعیت پرداختی</span>
                                <span class="badge rounded-pill {{ $statusBadge['class'] }} px-2 py-1">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">مبلغ کل هزینه خدمات و جراحی</span>
                                <span class="item-value">{{ $currency($totalCost) }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">مبلغ مشمول محاسبه بیمه</span>
                                <span class="item-value">{{ $currency($invoice->services_total) }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">سهم پرداخت بیمه</span>
                                <span class="item-value text-info">{{ $currency($invoice->insurance_amount) }}</span>
                            </div>

                            {{-- باکس برجسته سهم بیمار --}}
                            <div class="invoice-highlight-box d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">سهم نهایی بیمار:</span>
                                <span class="fw-bold fs-6 text-primary">{{ $currency($invoice->patient_amount) }}</span>
                            </div>

                            <div class="invoice-info-row mt-2">
                                <span class="item-label">مجموع دریافت‌شده</span>
                                <span class="item-value text-success">{{ $currency($totalPaid) }}</span>
                            </div>

                            {{-- باکس برجسته مانده بدهی با نوار قرمز رنگ --}}
                            <div class="invoice-highlight-box d-flex justify-content-between align-items-center"
                                style="border-right: 4px solid #ef4444;">
                                <span class="fw-bold text-danger">مانده بدهی قابل پرداخت:</span>
                                <span class="fw-bold fs-6 text-danger">{{ $currency($remaining) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- بخش اقلام صورتحساب --}}
        <section class="card invoice-card mb-4">
            <div class="card-header">
                <span class="fw-bold">
                    <i class="bi bi-card-checklist text-primary ms-1"></i> اقلام صورتحساب (خدمات و جراحی‌ها)
                </span>
            </div>

            <div class="table-responsive">
                <table class="table invoice-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>شرح خدمت / جراحی</th>
                            <th class="text-center">تعداد</th>
                            <th class="text-end">مبلغ واحد</th>
                            <th class="text-end">مبلغ کل</th>
                            <th class="text-center">مشمول بیمه</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- خدمات پذیرش --}}
                        @foreach ($invoice->admission->services ?? ($invoice->admission->admissionServices ?? []) as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->service?->title ?? 'خدمت درمانی' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">
                                    {{ number_format($item->unit_price ?? $item->total_price / max($item->quantity, 1)) }}
                                    ریال</td>
                                <td class="text-end">{{ number_format($item->total_price) }} ریال</td>
                                <td class="text-center text-success fw-bold">بله</td>
                            </tr>
                        @endforeach

                        {{-- جراحی‌ها --}}
                        @foreach ($invoice->admission->surgeries ?? [] as $surgery)
                            <tr>
                                <td class="fw-medium">جراحی: {{ $surgery->title }}</td>
                                <td class="text-center">1</td>
                                <td class="text-end">{{ number_format($surgery->base_price) }} ریال</td>
                                <td class="text-end">{{ number_format($surgery->base_price) }} ریال</td>
                                <td
                                    class="text-center {{ $surgery->is_covered_by_insurance ? 'text-success fw-bold' : 'text-muted' }}">
                                    {{ $surgery->is_covered_by_insurance ? 'بله' : 'خیر' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- بخش دریافت‌های بیمار و فرم ثبت دریافت --}}
        <section class="card invoice-card mb-4">
            <div class="card-header">
                <span class="fw-bold">
                    <i class="bi bi-cash-stack text-success ms-1"></i> دریافت‌های بیمار
                </span>
            </div>

            <div class="card-body">
                {{-- جدول تاریخچه دریافت‌ها --}}
                <div class="table-responsive mb-4">
                    <table class="table invoice-table align-middle">
                        <thead>
                            <tr>
                                <th>تاریخ پرداخت</th>
                                <th>روش پرداخت</th>
                                <th class="text-end">مبلغ پرداختی</th>
                                <th>توضیح / کد رهگیری</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($invoice->payments as $payment)
                                <tr>
                                    <td dir="ltr" class="text-end">
                                        {{ $payment->paid_at?->format('Y/m/d') ?? $payment->created_at->format('Y/m/d') }}
                                    </td>
                                    <td>
                                        @php
                                            $methods = [
                                                'cash' => 'نقدی',
                                                'card' => 'کارت‌خوان',
                                                'online' => 'اینترنتی',
                                                'cheque' => 'چک',
                                            ];
                                        @endphp
                                        <span
                                            class="badge text-bg-secondary border">{{ $methods[$payment->payment_method] ?? $payment->payment_method }}</span>
                                    </td>
                                    <td class="text-end fw-bold text-success">{{ $currency($payment->amount) }}</td>
                                    <td class="text-muted">{{ $payment->tracking_code ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">هنوز دریافتی برای این صورتحساب
                                        ثبت نشده است.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- فرم ثبت دریافت --}}
                @if ($remaining > 0)
                    <div class="invoice-section-divider pt-4">
                        <form action="{{ route('admin.invoices.payments.store', $invoice) }}" method="POST" novalidate>
                            @csrf

                            <div class="row g-3">
                                {{-- مبلغ دریافتی --}}
                                <div class="col-12 col-md-3">
                                    <label for="amount" class="form-label small">
                                        مبلغ دریافتی (ریال) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="amount" id="amount"
                                        class="form-control form-control-sm @error('amount') is-invalid @enderror"
                                        value="{{ old('amount', $remaining) }}" max="{{ $remaining }}"
                                        min="1" required>
                                    @error('amount')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="text-muted small mt-1">
                                        حداکثر: {{ number_format($remaining) }} ریال
                                    </div>
                                </div>

                                {{-- روش پرداخت --}}
                                <div class="col-12 col-md-3">
                                    <label for="payment_method" class="form-label small">
                                        روش پرداخت <span class="text-danger">*</span>
                                    </label>
                                    <select name="payment_method" id="payment_method"
                                        class="form-select form-select-sm @error('payment_method') is-invalid @enderror"
                                        required>
                                        <option value="cash" @selected(old('payment_method') == 'cash')>نقدی</option>
                                        <option value="card" @selected(old('payment_method') == 'card')>کارت‌خوان</option>
                                        <option value="online" @selected(old('payment_method') == 'online')>اینترنتی</option>
                                    </select>

                                    @error('payment_method')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- توضیح یا شماره پیگیری --}}
                                <div class="col-12 col-md-3">
                                    <label for="tracking_code" class="form-label small">
                                        توضیح / شماره پیگیری
                                    </label>
                                    <input type="text" name="tracking_code" id="tracking_code"
                                        class="form-control form-control-sm" placeholder="اختیاری"
                                        value="{{ old('tracking_code') }}">
                                </div>

                                {{-- دکمه ثبت دریافت --}}
                                <div class="col-12 col-md-3">
                                    <label
                                        class="form-label small d-none d-md-block opacity-0 user-select-none">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-success btn-sm px-3 shadow-sm rounded-2">
                                            <i class="bi bi-check2 ms-1"></i>
                                            ثبت دریافت
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                @endif

                {{-- <div class="mt-4 pt-3 invoice-section-divider">
                    <button type="button" class="btn btn-outline-danger btn-sm"
                        title="در صورت نیاز در گام بعدی پیاده‌سازی می‌شود">
                        ابطال صورتحساب
                    </button>
                </div> --}}

            </div>
        </section>

    </div>
@endsection
