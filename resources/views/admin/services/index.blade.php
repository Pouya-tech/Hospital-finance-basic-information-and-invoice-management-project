@extends('layouts.admin.master')

@section('title', 'مدیریت خدمات')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
               <h1 class="h3 mb-1 page-title">مدیریت خدمات</h1>
               <p class="small mb-0 page-subtitle">لیست خدمات بیمارستان و تعرفه‌های پایه</p>
            </div>

            <a href="{{ route('admin.services.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>افزودن خدمت جدید</span>
            </a>
        </div>

        <!-- Search bar -->
        <div class="row mb-4">
            <div class="col-12 col-md-4">
                <form action="{{ route('admin.services.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="جستجوی عنوان یا کد خدمت..."
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary">جستجو</button>
                    @if (request('search'))
                        <a href="{{ route('admin.services.index') }}" class="btn btn-danger">پاک</a>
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
                <table class="specialties-table table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>عنوان خدمت</th>
                            <th>کد خدمت</th>
                            <th>تعرفه پایه</th>
                           
                            <th>وضعیت</th>
                            <th class="text-end" style="width: 150px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td>{{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}</td>

                                <td class="fw-semibold">
                                    {{ $service->title }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $service->code }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($service->base_price) }} <small class="text-muted">تومان</small>
                                </td>

                                <td>
                                    @if ($service->is_active)
                                        <span class="badge bg-success text-white px-3 py-2">فعال</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-3 py-2">غیرفعال</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.services.edit', $service) }}"
                                            class="btn btn-sm btn-warning" title="ویرایش">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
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
                                        خدمتی با این مشخصات یافت نشد.
                                    </td>
                                </tr>
                            @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if ($services->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $services->links() }}
            </div>
        @endif
    </div>
@endsection
