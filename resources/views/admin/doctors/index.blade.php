@extends('layouts.admin.master')

@section('title', 'مدیریت پزشکان')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">

        {{-- Page header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
                <h1 class="h3 mb-1 page-title">مدیریت پزشکان</h1>
                <p class="small mb-0 page-subtitle">
                    لیست پزشکان بیمارستان و تخصص آن‌ها
                </p>
            </div>
            <div>
                <h1 class="h5 mb-1 text-secondary">
                    تعداد کل پزشکان:
                    <span class="badge bg-secondary text-white">{{ $doctors->total() }}</span>
                </h1>
            </div>

            <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>افزودن پزشک جدید</span>
            </a>
        </div>
        {{-- Session message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert"
                style="background-color: rgba(25, 135, 84, 0.15);
                       color: #2ecc71;
                       border-right: 4px solid #2ecc71 !important;">

                <i class="bi bi-check-circle-fill ms-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- Doctors table --}}
        <div class="specialties-card card border-0">
            <div class="table-responsive">
                <table class="specialties-table table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>نام پزشک</th>
                            <th>تخصص</th>
                            <th>کد نظام پزشکی</th>
                            <th>شماره تماس</th>
                            <th>وضعیت</th>
                            <th>تاریخ ثبت</th>
                            <th class="text-end" style="width: 150px;">
                                عملیات
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($doctors as $doctor)
                            <tr>
                                {{-- شماره ردیف با درنظرگرفتن صفحه‌بندی --}}
                                <td>
                                    {{ $loop->iteration + ($doctors->currentPage() - 1) * $doctors->perPage() }}
                                </td>

                                {{-- نام پزشک --}}
                                <td class="fw-semibold">
                                    {{ $doctor->full_name }}
                                </td>

                                {{-- نام تخصص از رابطه specialty --}}
                                <td>
                                    @if ($doctor->specialty)
                                        <span class="text-warning badge  bg-opacity-10 text-info px-2 py-1">
                                            {{ $doctor->specialty->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">بدون تخصص</span>
                                    @endif
                                </td>

                                {{-- کد نظام پزشکی --}}
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $doctor->medical_code }}
                                    </span>
                                </td>

                                {{-- شماره تماس --}}
                                <td dir="ltr" class="text-end">
                                    {{ $doctor->phone }}
                                </td>

                                {{-- وضعیت --}}
                                <td>
                                    @if ($doctor->is_active)
                                        <span class="badge bg-success text-white px-3 py-2">
                                            فعال
                                        </span>
                                    @else
                                        <span class="badge bg-secondary text-white px-3 py-2">
                                            غیرفعال
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $doctor->birth_date_jalalie ?? 'ثبت نشده' }}
                                </td>
                                {{-- عملیات --}}
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.doctors.edit', $doctor) }}"
                                            class="btn btn-sm btn-warning" title="ویرایش">

                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST"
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
                                <td colspan="7" class="text-center text-muted py-5">

                                    <i class="bi bi-person-badge display-6 d-block mb-2 opacity-50"></i>

                                    هنوز پزشکی در سیستم ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($doctors->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $doctors->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
@endsection
