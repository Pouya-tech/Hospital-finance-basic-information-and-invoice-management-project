<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorInvoice extends Model
{
    protected $fillable = [
        'doctor_id',
        'total_amount',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DoctorInvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DoctorInvoicePayment::class);
    }

    /**
     * مبلغ پرداخت‌شده برای این صورتحساب
     */
    public function paidAmount(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /**
     * مانده طلب پزشک از این صورتحساب
     */
    public function remainingAmount(): float
    {
        return max(0, (float) $this->total_amount - $this->paidAmount());
    }
}