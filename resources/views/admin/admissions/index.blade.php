@extends('layouts.admin.master')

@section('title', 'مدیریت پرونده‌ها')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
                <h1 class="h3 mb-1 page-title">مدیریت پرونده‌ها</h1>
                <p class="small mb-0 page-subtitle">فهرست پرونده‌های پذیرش بیماران و وضعیت بستری</p>
            </div>

            <a href="{{ route('admin.admissions.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>افزودن پرونده جدید</span>
            </a>
        </div>

        <!-- Search bar -->
        <div class="row mb-4">
            <div class="col-12 col-md-5">
                <form action="{{ route('admin.admissions.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control"
                        placeholder="جستجوی شماره پرونده یا نام بیمار..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary">جستجو</button>

                    @if (request('search'))
                        <a href="{{ route('admin.admissions.index') }}" class="btn btn-danger">پاک</a>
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
            </div>
        </div>

        <!-- Modern card table layout -->
        <div class="specialties-card card border-0">
            <div class="table-responsive">
                <table class="specialties-table table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-center" style="width: 140px;">شماره پرونده</th>
                            <th style="width: 180px;">بیمار</th>
                            <th style="width: 140px;">بیمه</th>
                            <th class="text-center" style="width: 130px;">تاریخ پذیرش</th>
                            <th class="text-center" style="width: 130px;">تاریخ ترخیص</th>
                            <th class="text-center" style="width: 120px;">وضعیت</th>
                            <th class="text-center" style="width: 150px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($admissions as $admission)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration + ($admissions->currentPage() - 1) * $admissions->perPage() }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $admission->admission_number }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $admission->patient?->full_name ?? ($admission->patient?->name ?? 'نامشخص') }}
                                </td>

                                <td>
                                    @if ($admission->insurance)
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            {{ $admission->insurance->name ?? ($admission->insurance->title ?? 'ثبت‌شده') }}
                                        </span>
                                    @else
                                        <span class="text-muted">آزاد</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ $admission->admitted_at_jalalie ?? '—' }}
                                </td>

                                <td class="text-center">
                                    {{ $admission->discharged_at_jalalie ?? '—' }}
                                </td>

                                <td class="text-center">
                                    @switch($admission->status)
                                        @case('admitted')
                                        @case('open')
                                            <span class="badge bg-primary text-white px-3 py-2">بستری</span>
                                        @break

                                        @case('discharged')
                                            <span class="badge bg-success text-white px-3 py-2">ترخیص‌شده</span>
                                        @break

                                        @case('cancelled')
                                            <span class="badge bg-danger text-white px-3 py-2">لغوشده</span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary text-white px-3 py-2">
                                                {{ $admission->status ?: 'نامشخص' }}
                                            </span>
                                    @endswitch
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.admissions.show', $admission) }}"
                                            class="btn btn-sm btn-info" title="مشاهده جزئیات">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.admissions.edit', $admission) }}"
                                            class="btn btn-sm btn-warning" title="ویرایش">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="bi bi-folder2-open display-6 d-block mb-2 opacity-50"></i>
                                        هنوز پرونده‌ای در سیستم ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $admissions->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endsection
