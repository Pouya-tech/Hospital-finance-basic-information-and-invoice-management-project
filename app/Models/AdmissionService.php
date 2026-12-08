<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionService extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_id',
        'service_id',
        'quantity',
        'unit_price',
        'total_price',
        'performed_at',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
        'unit_price' => 'integer',
        'total_price' => 'integer',
        'quantity' => 'integer',
    ];

    /**
     * ارتباط با پرونده بستری
     */
    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    /**
     * ارتباط با خدمت پایه
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}