@extends('layouts.admin.master')

@section('title', 'صدور صورتحساب پزشک')

@section('content')
    <div class="admission-show">
        <div class="row justify-content-center my-3">
            <div class="col-12 col-md-8 col-lg-6">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>خطاهای زیر را برطرف کنید:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
        </div>

        <div class="container-fluid py-4" style="max-width: 1000px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">صدور صورتحساب پزشک</h1>
                    <p class="small mb-0" style="color: var(--adm-text-muted);">
                        فقط سهم جراحی‌های تسویه‌نشدهٔ پرونده‌های ترخیص‌شده قابل انتخاب است.
                    </p>
                </div>

                <a href="{{ route('admin.doctor-invoices.index') }}"
                    class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-right"></i>
                    <span>بازگشت به فهرست</span>
                </a>
            </div>

            <div class="card admission-card">
                <div class="card-body">
                    {{-- انتخاب پزشک --}}
                    <form action="{{ route('admin.doctor-invoices.create') }}" method="GET" class="mb-4">
                        <label for="doctor_id" class="form-label">
                            پزشک <span class="text-danger">*</span>
                        </label>

                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <select name="doctor_id" id="doctor_id" class="form-select">
                                <option value="">انتخاب پزشک</option>

                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}"
                                        {{ (string) request('doctor_id') === (string) $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->full_name }}
                                        @if ($doctor->specialty)
                                            — {{ $doctor->specialty->name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="btn btn-outline-primary text-nowrap">
                                <i class="bi bi-search ms-1"></i>
                                نمایش جراحی‌ها
                            </button>
                        </div>
                    </form>

                    @if ($selectedDoctor)
                        <form action="{{ route('admin.doctor-invoices.store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">

                            <div class="table-responsive">
                                <table class="table admission-table align-middle">
                                    <thead>
                                        <tr>
                                            <th class="text-center">انتخاب</th>
                                            <th>جراحی</th>
                                            <th>بیمار / پرونده</th>
                                            <th>تخصص</th>
                                            <th>درصد</th>
                                            <th class="text-end">مبلغ سهم</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($uninvoicedShares as $share)
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="surgery_doctor_ids[]"
                                                        value="{{ $share->id }}" class="form-check-input"
                                                        {{ in_array($share->id, old('surgery_doctor_ids', [])) ? 'checked' : '' }}>
                                                </td>

                                                <td>
                                                    {{ $share->surgery->name ?? '—' }}
                                                    @if ($share->surgery?->performed_at)
                                                        <div class="small" style="color: var(--adm-text-muted);">
                                                            {{ $share->surgery->performed_at }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $share->surgery?->admission?->patient?->full_name ?? '—' }}
                                                    @if ($share->surgery?->admission?->admission_number)
                                                        <div class="small" style="color: var(--adm-text-muted);" dir="ltr">
                                                            {{ $share->surgery->admission->admission_number }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <td>{{ $selectedDoctor->specialty->name ?? '—' }}</td>
                                                <td>{{ $share->share_percentage }}٪</td>

                                                <td class="text-end text-nowrap share-amount"
                                                    data-amount="{{ $share->share_amount }}">
                                                    {{ number_format($share->share_amount) }} تومان
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    سهم جراحیِ تسویه‌نشده‌ای برای این پزشک پیدا نشد.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                    @if ($uninvoicedShares->isNotEmpty())
                                        <tfoot>
                                            <tr>
                                                <th colspan="5" class="text-end" style="background-color: var(--adm-table-th-bg); color: var(--adm-table-th-color);">جمع موارد انتخاب‌شده</th>
                                                <th class="text-end" style="background-color: var(--adm-table-th-bg); color: var(--adm-table-th-color);">
                                                    <span id="selected-total">۰</span> تومان
                                                </th>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-12 col-md-6">
                                    <label for="issued_at" class="form-label">
                                        تاریخ صدور <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="issued_at" id="issued_at"
                                        class="form-control @error('issued_at') is-invalid @enderror"
                                        value="{{ old('issued_at', now()->format('Y-m-d')) }}">
                                    @error('issued_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="description" class="form-label">توضیحات</label>
                                    <input type="text" name="description" id="description"
                                        class="form-control @error('description') is-invalid @enderror"
                                        value="{{ old('description') }}">
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('admin.doctor-invoices.index') }}" class="btn btn-outline-secondary px-4">
                                    انصراف
                                </a>

                                <button type="submit" class="btn btn-success px-4" @disabled($uninvoicedShares->isEmpty())>
                                    <i class="bi bi-check-lg ms-1"></i>
                                    صدور صورتحساب
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($selectedDoctor && $uninvoicedShares->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const checkboxes = document.querySelectorAll('input[name="surgery_doctor_ids[]"]');
                const totalElement = document.getElementById('selected-total');

                function updateTotal() {
                    let total = 0;

                    checkboxes.forEach(function(checkbox) {
                        if (checkbox.checked) {
                            total += Number(checkbox.closest('tr').dataset.amount || 0);
                        }
                    });

                    totalElement.textContent = new Intl.NumberFormat('fa-IR').format(total);
                }

                checkboxes.forEach(function(checkbox) {
                    const amountCell = checkbox.closest('tr').querySelector('.share-amount');
                    checkbox.closest('tr').dataset.amount = amountCell?.dataset.amount || 0;
                    checkbox.addEventListener('change', updateTotal);
                });

                updateTotal();
            });
        </script>
    @endif
@endsection
