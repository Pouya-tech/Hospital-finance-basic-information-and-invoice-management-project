@extends('layouts.admin.master')

@section('title', 'داشبورد مدیریت مالی و بیمارستانی')

@section('content')
    <div class="container-fluid hospital-dashboard">

        <div class="app-content-header mb-4 px-0">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="dashboard-title mb-0 fs-3 fw-bold">
                        داشبورد مدیریت و تسویه بیمارستان
                    </h1>
                    <p class="text-muted small mb-0 mt-1">
                        خلاصه وضعیت مالی، صندوق و پذیرش‌های امروز
                    </p>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item active" aria-current="page">
                                داشبورد مالی /
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon stat-icon-primary"><i class="bi bi-people-fill"></i></span>
                        <div>
                            <p class="stat-label mb-1">کل پذیرش‌ها</p>
                            <h2 class="stat-value mb-0">{{ $totalAdmissions ?? 00 }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon stat-icon-success"><i class="bi bi-cash-coin"></i></span>
                        <div>
                            <p class="stat-label mb-1">تسویه‌شده امروز</p>
                            <h2 class="stat-value mb-0">{{ $settledCount ?? 318 }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon stat-icon-warning"><i class="bi bi-file-earmark-medical-fill"></i></span>
                        <div>
                            <p class="stat-label mb-1">در انتظار تایید بیمه</p>
                            <h2 class="stat-value mb-0">{{ $pendingInsuranceCount ?? 64 }}</h2>
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon stat-icon-info"><i class="bi bi-wallet2"></i></span>
                        <div>
                            <p class="stat-label mb-1">بدهی معوق بیماران</p>
                            <h2 class="stat-value fs-4 mb-0">
                                {{ number_format($remainingAmount ?? '0')  }} <small class="fs-6 text-muted">تومان</small>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-bold">آخرین پرونده‌ها</h5>
                        <a href="{{ route('admin.admissions.index') }}" class="btn btn-sm btn-primary">
                            مشاهده همه
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="py-3 px-3">کد پرونده</th>
                                        <th class="py-3">نام بیمار</th>
                                        <th class="py-3">تاریخ پذیرش</th>
                                        <th class="py-3">وضعیت</th>
                                        <th class="py-3">مشاهده</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse (($latestAdmissions ?? collect()) as $admission)
                                        @php
                                            $statusLabel = match ($admission->status) {
                                                'admitted', 'open' => 'بستری',
                                                'discharged' => 'ترخیص‌شده',
                                                'cancelled' => 'لغوشده',
                                                default => $admission->status ?: 'نامشخص',
                                            };

                                            $statusClass = match ($admission->status) {
                                                'admitted', 'open' => 'bg-primary',
                                                'discharged' => 'bg-success',
                                                'cancelled' => 'bg-secondary',
                                                default => 'bg-light text-dark',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="px-3 fw-bold text-primary">
                                                {{ $admission->file_number ?? '#' . $admission->id }}
                                            </td>
                                            <td>
                                                {{ $admission->patient?->full_name ?? ($admission->patient?->name ?? '—') }}
                                            </td>
                                            <td>
                                                {{ $admission->admitted_at?->format('Y/m/d') ?? '—' }}
                                            </td>
                                            <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                            <td>
                                                <a href="{{ route('admin.admissions.show', $admission) }}"
                                                    class="btn btn-sm btn-info" title="مشاهده جزئیات"
                                                    aria-label="مشاهده جزئیات پرونده">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                هنوز پرونده‌ای ثبت نشده است.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent py-3">
                        <h5 class="card-title mb-0 fw-bold">دسترسی سریع مالی</h5>
                    </div>
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="{{ route('admin.admissions.create') }}" class="quick-action-link">
                            <span><i class="bi bi-person-plus-fill ms-2 text-primary"></i> ثبت پذیرش و پرونده جدید</span>
                            <i class="bi bi-chevron-left small"></i>
                        </a>
                        <a href="{{ route('admin.invoices.index') }}" class="quick-action-link">
                            <span><i class="bi bi-receipt ms-2 text-success"></i> صدور صورتحساب و تسویه</span>
                            <i class="bi bi-chevron-left small"></i>
                        </a>
                        {{-- <a href="#" class="quick-action-link">
                            <span><i class="bi bi-file-earmark-text ms-2 text-info"></i> استعلام اسناد بیمه تکمیلی</span>
                            <i class="bi bi-chevron-left small"></i>
                        </a>
                        <a href="#" class="quick-action-link">
                            <span><i class="bi bi-bar-chart-line ms-2 text-secondary"></i> گزارش درآمد روزانه صندوق</span>
                            <i class="bi bi-chevron-left small"></i>
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
