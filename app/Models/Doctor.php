<?php

namespace App\Models;

use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'specialty_id',
        'full_name',
        'medical_code',
        'phone',
        'is_active',
    ];

    /**
     * Doctor's relationship with specialty.
     */
    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    /**
     * جراحی‌هایی که این پزشک در آن‌ها مشارکت داشته است
     */
    public function surgeries(): BelongsToMany
    {
        return $this->belongsToMany(Surgery::class, 'surgery_doctors')
            ->using(SurgeryDoctor::class)
            ->withPivot(['id', 'share_percent', 'share_amount'])
            ->withTimestamps();
    }


    public function getBirthDateJalalieAttribute(): string
    {

        if (!$this->created_at) {
            return '-';
        }

        return Verta::instance($this->created_at)->format('Y/m/d');
    }
    /**
     * Scope a query to only include active doctors.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(DoctorInvoice::class);
    }

    public function uninvoicedSurgeryDoctors(): HasMany
    {
        return $this->hasMany(SurgeryDoctor::class, 'doctor_id')->whereNull('invoiced_at');
    }
}