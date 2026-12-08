<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_id',
        'invoice_number',
        'services_total',
        'insurance_amount',
        'surgery_total',
        'patient_amount',
        'status',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'services_total' => 'integer',
            'insurance_amount' => 'integer',
            'surgery_total' => 'integer',
            'patient_amount' => 'integer',
            'issued_at' => 'datetime',
        ];
    }

    // هر صورتحساب متعلق به یک پرونده بستری است
    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    // هر صورتحساب می‌تواند چند پرداخت داشته باشد
    public function payments(): HasMany
    {
        return $this->hasMany(PatientInvoicePayment::class);
    }

    // مجموع تمام پرداخت‌های ثبت‌شده برای این صورتحساب
    public function paidAmount(): int
    {
        return (int) $this->payments()->sum('amount');
    }

    // مانده بدهی قابل پرداخت توسط بیمار
    public function remainingAmount(): int
    {
        $remaining = $this->patient_amount - $this->paidAmount();
        return max(0, $remaining);
    }

    // فیلتر جستجو بر اساس شماره صورتحساب یا نام و کدملی بیمار
    public function scopeFilterSearch($query, ?string $search)
    {
        return $query->when($search, function ($q, $search) {
            $search = trim($search);
            $q->where(function ($subQ) use ($search) {
                $subQ->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('admission.patient', function ($patientQ) use ($search) {
                        $patientQ->where('full_name', 'like', "%{$search}%")
                            ->orWhere('is_active', 'like', "%{$search}%");
                    });
            });
        });
    }

    // فیلتر بر اساس وضعیت صورتحساب
    public function scopeFilterStatus($query, ?string $status)
    {
        return $query->when($status, fn($q, $status) => $q->where('status', $status));
    }
}