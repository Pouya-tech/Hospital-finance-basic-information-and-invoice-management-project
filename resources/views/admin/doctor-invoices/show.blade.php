@extends('layouts.admin.master')

@section('title', 'صورتحساب پزشک ' . ($doctorInvoice->doctor->full_name ?? ''))

@section('content')
    @php
        $currency = fn($amount) => number_format((float) ($amount ?? 0)) . ' تومان';

        $totalPaid = method_exists($doctorInvoice, 'paidAmount')
            ? $doctorInvoice->paidAmount()
            : $doctorInvoice->payments->sum('amount');
        $remaining = method_exists($doctorInvoice, 'remainingAmount')
            ? $doctorInvoice->remainingAmount()
            : max(0, (float) $doctorInvoice->total_amount - $totalPaid);

        $statusBadge = match (true) {
            $remaining <= 0 => ['class' => 'text-bg-success', 'label' => 'تسویه‌شده'],
            $totalPaid > 0 => ['class' => 'text-bg-warning', 'label' => 'پرداخت جزئی'],
            default => ['class' => 'text-bg-danger', 'label' => 'پرداخت‌نشده'],
        };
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
                <h1 class="h4 fw-bold mb-1">صورتحساب پزشک #{{ $doctorInvoice->id }}</h1>
                <span class="text-muted small">
                    پزشک طرف‌حساب:
                    <span class="fw-semibold">{{ $doctorInvoice->doctor->full_name ?? '—' }}</span>
                    @if ($doctorInvoice->doctor?->specialty)
                        ({{ $doctorInvoice->doctor->specialty->name }})
                    @endif
                </span>
            </div>
            <div class="btn-group shadow-sm" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="bi bi-printer ms-1"></i> چاپ
                </button>
                <a href="{{ route('admin.doctor-invoices.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-return-right ms-1"></i> بازگشت به فهرست
                </a>
            </div>
        </div>

        {{-- دو کارت مستقل: مشخصات و خلاصه مالی --}}
        <div class="row g-4 mb-4">

            {{-- کارت اول: مشخصات صورتحساب و پزشک --}}
            <div class="col-12 col-lg-6">
                <div class="card invoice-card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-bold">
                            <i class="bi bi-info-circle text-primary ms-1"></i> مشخصات صورتحساب و پزشک
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="invoice-info-list">
                            <div class="invoice-info-row">
                                <span class="item-label">شناسه صورتحساب</span>
                                <span class="item-value font-monospace">#{{ $doctorInvoice->id }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">نام پزشک</span>
                                <span class="item-value">{{ $doctorInvoice->doctor->full_name ?? '—' }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">کد نظام پزشکی</span>
                                <span
                                    class="item-value font-monospace">{{ $doctorInvoice->doctor->medical_code ?? '—' }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">تخصص</span>
                                <span class="item-value">{{ $doctorInvoice->doctor->specialty->name ?? '—' }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">شماره تماس</span>
                                <span class="item-value font-monospace"
                                    dir="ltr">{{ $doctorInvoice->doctor->phone ?? '—' }}</span>
                            </div>
                            <div class="invoice-info-row">
                                <span class="item-label">تاریخ صدور</span>
                                <span class="item-value" dir="ltr">
                                    {{ $doctorInvoice->issued_at ? \Hekmatinasser\Verta\Verta::instance($doctorInvoice->issued_at)->format('Y/m/d') : '—' }}
                                </span>
                            </div>
                            @if ($doctorInvoice->description)
                                <div class="invoice-info-row">
                                    <span class="item-label">توضیحات</span>
                                    <span class="item-value">{{ $doctorInvoice->description }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- کارت دوم: وضعیت مالی و تسویه --}}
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
                                <span class="item-label">تعداد سهم‌های جراحی</span>
                                <span class="item-value">{{ $doctorInvoice->items->count() }} مورد</span>
                            </div>

                            {{-- باکس برجسته مبلغ کل صورتحساب --}}
                            <div class="invoice-highlight-box d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">مبلغ کل بستانکاری پزشک:</span>
                                <span
                                    class="fw-bold fs-6 text-primary">{{ $currency($doctorInvoice->total_amount) }}</span>
                            </div>

                            <div class="invoice-info-row mt-2">
                                <span class="item-label">مجموع واریزشده به پزشک</span>
                                <span class="item-value text-success">{{ $currency($totalPaid) }}</span>
                            </div>

                            {{-- باکس مانده بدهی با نوار رنگی --}}
                            <div class="invoice-highlight-box d-flex justify-content-between align-items-center"
                                style="border-right: 4px solid #ef4444;">
                                <span class="fw-bold text-danger">مانده قابل پرداخت بیمارستان:</span>
                                <span class="fw-bold fs-6 text-danger">{{ $currency($remaining) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- بخش اقلام صورتحساب (سهم جراحی‌ها) --}}
        <section class="card invoice-card mb-4">
            <div class="card-header">
                <span class="fw-bold">
                    <i class="bi bi-card-checklist text-primary ms-1"></i> اقلام صورتحساب (سهم‌های جراحی)
                </span>
            </div>

            <div class="table-responsive">
                <table class="table invoice-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">ردیف</th>
                            <th>عمل جراحی</th>
                            <th>بیمار / شماره پرونده</th>
                            <th class="text-center">درصد سهم</th>
                            <th class="text-end">مبلغ کل جراحی</th>
                            <th class="text-end">مبلغ سهم پزشک</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctorInvoice->items as $index => $item)
                            @php
                                $surgeryDoc = $item->surgeryDoctor;
                                $surgery = $surgeryDoc?->surgery;
                                $admission = $surgery?->admission;
                            @endphp
                            <tr>
                                <td class="text-center font-monospace">{{ $index + 1 }}</td>
                                <td class="fw-medium">
                                    {{ $surgery->title ?? ($surgery->name ?? 'عمل جراحی') }}
                                    @if ($surgery?->performed_at)
                                        <div class="small text-muted" dir="ltr">{{ $surgery->performed_at }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $admission?->patient?->full_name ?? '—' }}</div>
                                    @if ($admission?->admission_number)
                                        <span class="small text-muted font-monospace" dir="ltr">
                                            {{ $admission->admission_number }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center font-monospace">
                                    {{ $surgeryDoc->share_percent ?? ($surgeryDoc->share_percentage ?? '—') }}٪
                                </td>
                                <td class="text-end">
                                    {{ number_format((float) ($surgery->total_price ?? ($surgery->base_price ?? 0))) }}
                                    تومان
                                </td>
                                <td class="text-end fw-bold text-success">
                                    {{ number_format((float) ($item->amount ?? ($surgeryDoc->share_amount ?? 0))) }} تومان
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">آیتمی در این صورتحساب وجود ندارد.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- بخش پرداختی‌ها / واریزی‌های بیمارستان به پزشک --}}
        <section class="card invoice-card mb-4">
            <div class="card-header">
                <span class="fw-bold">
                    <i class="bi bi-cash-stack text-success ms-1"></i> پرداخت‌های صورت‌گرفته به پزشک
                </span>
            </div>

            <div class="card-body">
                {{-- جدول تاریخچه پرداخت‌ها --}}
                <div class="table-responsive mb-4">
                    <table class="table invoice-table align-middle">
                        <thead>
                            <tr>
                                <th>تاریخ پرداخت</th>
                                <th>روش پرداخت</th>
                                <th class="text-end">مبلغ پرداختی</th>
                                <th>شماره پیگیری / فیش</th>
                                <th>توضیحات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($doctorInvoice->payments as $payment)
                                <tr>
                                    <td dir="ltr" class="text-end">
                                        {{ $payment->paid_at ? \Hekmatinasser\Verta\Verta::instance($payment->paid_at)->format('Y/m/d') : $payment->created_at->format('Y/m/d') }}
                                    </td>
                                    <td>
                                        @php
                                            $methods = [
                                                'cash' => 'نقدی',
                                                'card' => 'کارت به کارت',
                                                'bank_transfer' => 'حواله پایا/ساتنا',
                                                'cheque' => 'چک بانکی',
                                            ];
                                        @endphp
                                        <span class="badge text-bg-secondary border">
                                            {{ $methods[$payment->payment_method] ?? $payment->payment_method }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold text-success">{{ $currency($payment->amount) }}</td>
                                    <td class="text-muted font-monospace">{{ $payment->tracking_code ?: '—' }}</td>
                                    <td class="text-muted small">{{ $payment->note ?? ($payment->description ?? '—') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        هنوز هیچ پرداختی برای این صورتحساب ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- فرم ثبت پرداخت جدید به پزشک --}}
                @if ($remaining > 0)
                    <div class="invoice-section-divider pt-4">
                        <form action="{{ route('admin.doctor-invoices.payments.store', $doctorInvoice) }}" method="POST"
                            novalidate>
                            @csrf

                            <div class="row g-3">
                                {{-- مبلغ پرداختی --}}
                                <div class="col-12 col-md-3">
                                    <label for="amount" class="form-label small">
                                        مبلغ پرداختی (تومان) <span class="text-danger">*</span>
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
                                        حداکثر: {{ number_format($remaining) }} تومان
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
                                        <option value="bank_transfer" @selected(old('payment_method') == 'bank_transfer')>حواله پایا/ساتنا
                                        </option>
                                        <option value="card" @selected(old('payment_method') == 'card')>کارت به کارت</option>
                                        <option value="cheque" @selected(old('payment_method') == 'cheque')>چک بانکی</option>
                                        <option value="cash" @selected(old('payment_method') == 'cash')>نقدی</option>
                                    </select>

                                    @error('payment_method')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- کد رهگیری --}}
                                <div class="col-12 col-md-3">
                                    <label for="tracking_code" class="form-label small">
                                        شماره پیگیری / شماره چک
                                    </label>
                                    <input type="text" name="tracking_code" id="tracking_code"
                                        class="form-control form-control-sm" placeholder="اختیاری"
                                        value="{{ old('tracking_code') }}">
                                </div>

                                {{-- دکمه ثبت پرداخت --}}
                                <div class="col-12 col-md-3">
                                    <label
                                        class="form-label small d-none d-md-block opacity-0 user-select-none">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-success btn-sm px-3 shadow-sm rounded-2">
                                            <i class="bi bi-check2 ms-1"></i>
                                            ثبت پرداخت به پزشک
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                @endif

            </div>
        </section>

    </div>
@endsection
