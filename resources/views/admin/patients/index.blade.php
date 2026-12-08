@extends('layouts.admin.master')

@section('title', 'بیماران')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
                <h1 class="h3 mb-1 page-title">مدیریت بیماران</h1>
                <p class="small mb-0 page-subtitle">لیست بیماران ثبت‌شده در بیمارستان</p>
            </div>

            <a href="{{ route('admin.patients.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>افزودن بیمار جدید</span>
            </a>
        </div>
        <!-- Search bar -->
        <div class="row mb-4">
            <div class="col-12 col-md-4">
                <form action="{{ route('admin.patients.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="جستجوی بیماران   ..."
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary">جستجو</button>
                    @if (request('search'))
                        <a href="{{ route('admin.patients.index') }}" class="btn btn-danger">پاک</a>
                    @endif
                </form>
            </div>
        </div>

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

        <!-- Patients table -->
        <div class="specialties-card card border-0">
            <div class="table-responsive">
                <table class="specialties-table table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>نام بیمار</th>
                            <th>کد ملی</th>
                            <th>تاریخ تولد</th>
                            <th>جنسیت</th>
                            <th>شماره تماس</th>
                            <th>آدرس</th>
                            <th class="text-end" style="width: 150px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($patients as $patient)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($patients->currentPage() - 1) * $patients->perPage() }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $patient->full_name }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $patient->national_code }}
                                    </span>
                                </td>

                                <td>
                                    {{ $patient->birth_date_jalalie ?? 'ثبت نشده' }}
                                </td>

                                <td>
                                    @switch($patient->gender)
                                        @case('male')
                                        @case('مرد')
                                            <span class=" text-white px-3 py-2">مرد</span>
                                        @break

                                        @case('female')
                                        @case('زن')
                                            <span class=" text-white px-3 py-2">زن</span>
                                        @break

                                        @default
                                            <span class="text-muted">ثبت نشده</span>
                                    @endswitch
                                </td>

                                <td dir="ltr" class="text-end">
                                    {{ $patient->phone ?? 'ثبت نشده' }}
                                </td>

                                <td>
                                    {{ $patient->address ?? 'ثبت نشده' }}
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        {{-- Edit button --}}
                                        <a href="{{ route('admin.patients.edit', $patient) }}"
                                            class="btn btn-sm btn-warning" title="ویرایش">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Delete form and button --}}
                                        <form action="{{ route('admin.patients.destroy', $patient) }}" method="POST"
                                            data-confirm-delete>

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-5">
                                        <i class="bi bi-receipt display-6 d-block mb-2 opacity-50"></i>
                                        بیمار با این مشخصات یافت نشد.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if ($patients->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $patients->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    @endsection
