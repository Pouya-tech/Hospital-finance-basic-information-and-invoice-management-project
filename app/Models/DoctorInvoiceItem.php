<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorInvoiceItem extends Model
{
    protected $fillable = [
        'doctor_invoice_id',
        'surgery_doctor_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function doctorInvoice(): BelongsTo
    {
        return $this->belongsTo(DoctorInvoice::class);
    }

    public function surgeryDoctor(): BelongsTo
    {
        return $this->belongsTo(SurgeryDoctor::class);
    }
}