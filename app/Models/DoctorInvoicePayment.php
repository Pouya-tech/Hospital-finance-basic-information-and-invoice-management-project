<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorInvoicePayment extends Model
{
    protected $fillable = [
        'doctor_invoice_id',
        'amount',
        'paid_at',
        'tracking_code',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount'  => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function doctorInvoice(): BelongsTo
    {
        return $this->belongsTo(DoctorInvoice::class);
    }
}