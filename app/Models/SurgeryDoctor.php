<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SurgeryDoctor extends Pivot
{
    protected $table = 'surgery_doctors';

    protected $fillable = [
        'surgery_id',
        'doctor_id',
        'share_percent',
        'share_amount',
        'invoiced_at',
    ];

    protected function casts(): array
    {
        return [
            'share_percent' => 'decimal:2',
            'share_amount'  => 'decimal:2',
            'invoiced_at'   => 'datetime',
        ];
    }

    public function surgery(): BelongsTo
    {
        return $this->belongsTo(Surgery::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function invoiceItem(): HasOne
    {
        return $this->hasOne(DoctorInvoice::class);
    }
}