@extends('layouts.admin.master')

@section('title', 'تخصص‌ها و بخش‌ها')

@push('styles')
    @vite('resources/css/specialties.css')
@endpush

@section('content')
    <div class="specialties-container container-fluid py-4">
        <!-- هدر صفحه -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="page-heading">
                <h1 class="h3 mb-1 page-title">مدیریت تخصص‌ها و بخش‌ها</h1>
              <p class="small mb-0 page-subtitle">لیست تخصص‌های بیمارستانی و درصد سهم پزشکان</p>
            </div>

            <a href="{{ route('admin.specialties.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>افزودن تخصص جدید</span>
            </a>
        </div>
        {{-- Session message error --}}
        <div class="row justify-content-center my-3">
            <div class="col-12 col-md-8 col-lg-6">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>
        {{-- Session message success --}}
        <div class="row justify-content-center my-3">
            <div class="col-12 col-md-8 col-lg-6">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert"
                        style="background-color: rgba(25, 135, 84, 0.15); color: #2ecc71; border-right: 4px solid #2ecc71 !important;">
                        <i class="bi bi-check-circle-fill ms-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
        </div>
        <!-- جدول در قالب کارت مدرن -->
        <div class="specialties-card card border-0">
            <div class="table-responsive">
                <table class="specialties-table table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>نام تخصص</th>
                            <th>درصد سهم</th>
                            <th>وضعیت</th>
                            <th class="text-end" style="width: 150px;">عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($specialties as $specialty)
                            <tr>
                                <td>{{ $loop->iteration + ($specialties->currentPage() - 1) * $specialties->perPage() }}
                                </td>

                                <td class="fw-semibold">{{ $specialty->name }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $specialty->share_percent }}٪
                                    </span>
                                </td>
                                
                                <td>
                                    @if ($specialty->is_active)
                                        <span class="badge bg-success text-white px-3 py-2">فعال</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-3 py-2">غیرفعال</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        {{-- دکمه ویرایش --}}
                                        <a href="{{ route('admin.specialties.edit', $specialty) }}"
                                            class="btn btn-sm btn-warning" title="ویرایش">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- دکمه حذف --}}
                                        <form action="{{ route('admin.specialties.destroy', $specialty) }}" method="POST"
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
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-folder2-open display-6 d-block mb-2 opacity-50"></i>
                                    هنوز تخصصی در سیستم ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- صفحه‌بندی -->
        @if ($specialties->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $specialties->links() }}
            </div>
        @endif
    </div>
@endsection
