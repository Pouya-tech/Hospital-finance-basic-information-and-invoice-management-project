@extends('layouts.admin.master')

@section('title', 'صورتحساب‌های پزشکان')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
                <h1 class="h3 mb-1 page-title">صورتحساب‌های پزشکان</h1>
                <p class="small mb-0 page-subtitle">فهرست صورتحساب‌های صادرشده، واریزی‌های بیمارستان و مانده طلب پزشکان</p>
            </div>
            <div>
                <a href="{{ route('admin.doctor-invoices.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    صدور صورتحساب جدید
                </a>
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
                            <th class="text-center" style="width: 70px;">شناسه</th>
                            <th>نام پزشک</th>
                            <th>تخصص</th>
                            <th class="text-center">تاریخ صدور</th>
                            <th class="text-center">مبلغ کل طلب</th>
                            <th class="text-center">پرداخت شده</th>
                            <th class="text-center">مانده</th>
                            <th class="text-center">وضعیت</th>
                            <th class="text-center" style="width: 100px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($invoices as $invoice)
                            @php
                                $paid = $invoice->paidAmount();
                                $remaining = $invoice->remainingAmount();
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1 font-monospace">
                                        DOC-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $invoice->doctor?->full_name ?? 'نامشخص' }}
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $invoice->doctor?->specialty?->name ?? '—' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    {{ $invoice->issued_at ? verta($invoice->issued_at)->format('Y/m/d') : '—' }}
                                </td>

                                <td class="text-center fw-bold">
                                    {{ number_format($invoice->total_amount) }} تومان
                                </td>

                                <td class="text-center fw-bold">
                                    {{ number_format($paid) }} تومان
                                </td>

                                <td class="text-center fw-bold {{ $remaining > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ number_format($remaining) }} تومان
                                </td>

                                <td class="text-center">
                                    @if ($remaining == 0)
                                        <span class="badge bg-success text-white px-3 py-2">تسویه‌شده</span>
                                    @elseif ($paid > 0)
                                        <span class="badge bg-warning text-dark px-3 py-2">تسویه ناقص</span>
                                    @else
                                        <span class="badge bg-danger text-white px-3 py-2">پرداخت‌نشده</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.doctor-invoices.show', $invoice) }}"
                                        class="btn btn-sm btn-info text-white" title="مشاهده جزئیات و ثبت پرداخت">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="bi bi-receipt display-6 d-block mb-2 opacity-50"></i>
                                    هیچ صورتحسابی برای پزشکان صادر نشده است.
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
