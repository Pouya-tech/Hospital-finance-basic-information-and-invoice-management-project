<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientInvoicePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_invoice_id',
        'amount',
        'payment_method',
        'tracking_code',
        'paid_at',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    // هر پرداخت متعلق به یک صورتحساب است
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(PatientInvoice::class, 'patient_invoice_id');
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
                            ->orWhere('national_code', 'like', "%{$search}%");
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