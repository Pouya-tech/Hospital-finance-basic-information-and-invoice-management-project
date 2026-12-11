@extends('layouts.admin.master')

@section('title', 'مدیریت صورتحساب‌ها')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
                <h1 class="h3 mb-1 page-title">مدیریت صورتحساب‌ها</h1>
                <p class="small mb-0 page-subtitle">فهرست صورتحساب‌های بیماران، وضعیت پرداخت و مانده بدهی</p>
            </div>
        </div>

        <!-- Search & Filter bar -->
        <div class="row mb-4">
            <div class="col-12 col-md-8 col-lg-6">
                <form action="{{ route('admin.invoices.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control"
                        placeholder="جستجوی شماره صورتحساب، نام بیمار یا کدملی..." value="{{ request('search') }}">

                    <select name="status" class="form-select" style="max-width: 170px;">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>پرداخت‌نشده</option>
                        <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>پرداخت ناقص</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>تسویه‌شده</option>
                    </select>

                    <button type="submit" class="btn btn-secondary">جستجو</button>

                    @if (request()->hasAny(['search', 'status']) && (request('search') || request('status')))
                        <a href="{{ route('admin.invoices.index') }}" class="btn btn-danger">پاک</a>
                    @endif
                </form>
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
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert"
                        style="background-color: rgba(220, 53, 69, 0.15); color: #e74c3c; border-right: 4px solid #e74c3c !important;">
                        <i class="bi bi-exclamation-triangle-fill ms-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Modern card table layout -->
        <div class="specialties-card card border-0">
            <div class="table-responsive">
                <table class="specialties-table table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">شماره</th>
                            <th>بیمار</th>
                            <th class="text-center">تاریخ صدور</th>
                            <th class="text-center">مبلغ کل</th>
                            <th class="text-center">سهم بیمه</th>
                            <th class="text-center">سهم بیمار</th>
                            <th class="text-center">پرداخت شده</th>
                            <th class="text-center">مانده</th>
                            <th class="text-center">وضعیت</th>
                            <th class="text-center" style="width: 100px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($invoices as $invoice)
                            @php
                                $remaining = $invoice->remainingAmount();
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1 font-monospace">
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $invoice->admission?->patient?->full_name ?? ($invoice->admission?->patient?->name ?? 'نامشخص') }}
                                </td>

                                <td class="text-center">
                                    {{ $invoice->issued_at_jalali ?? ($invoice->created_at ? verta($invoice->created_at)->format('Y/m/d') : '—') }}
                                </td>

                                <td class="text-center fw-bold">
                                    {{ number_format(($invoice->services_total ?? 0) + ($invoice->surgery_total ?? 0)) }}
                                    تومان
                                </td>

                                <td class="text-center">
                                    {{ number_format($invoice->insurance_amount ?? 0) }} تومان
                                </td>

                                <td class="text-center">
                                    {{ number_format($invoice->patient_amount ?? 0) }} تومان
                                </td>

                                <td class="text-center">
                                    {{ number_format($invoice->payments->sum('amount')) }} تومان
                                </td>

                                <td class="text-center fw-bold {{ $remaining > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ number_format(max(0, ($invoice->patient_amount ?? 0) - $invoice->payments->sum('amount'))) }}
                                    تومان
                                </td>

                                <td class="text-center">
                                    @switch($invoice->status)
                                        @case('paid')
                                            <span class="badge bg-success text-white px-3 py-2">تسویه‌شده</span>
                                        @break

                                        @case('partial')
                                            <span class="badge bg-warning text-dark px-3 py-2">پرداخت ناقص</span>
                                        @break

                                        @case('unpaid')
                                            <span class="badge bg-danger text-white px-3 py-2">پرداخت‌نشده</span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary text-white px-3 py-2">
                                                {{ $invoice->status ?: 'نامشخص' }}
                                            </span>
                                    @endswitch
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.invoices.show', $invoice) }}"
                                        class="btn btn-sm btn-info text-white" title="مشاهده صورتحساب و پرداخت‌ها">
                                        <i class="bi bi-receipt"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-5">
                                        <i class="bi bi-receipt display-6 d-block mb-2 opacity-50"></i>
                                        صورتحسابی با این مشخصات یافت نشد.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $invoices->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endsection
