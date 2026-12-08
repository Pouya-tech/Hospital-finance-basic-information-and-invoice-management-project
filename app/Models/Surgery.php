<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surgery extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_id',
        'title',
        'base_price',
        'is_covered_by_insurance',
        'surgeried_at',
        'hospital_share',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'base_price'              => 'float',
            'hospital_share'          => 'float',
            'is_covered_by_insurance' => 'boolean',
            'surgeried_at'            => 'datetime',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function surgeryDoctors(): HasMany
    {
        return $this->hasMany(SurgeryDoctor::class);
    }

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'surgery_doctors')
            ->using(SurgeryDoctor::class)
            ->withPivot(['id', 'share_percent', 'share_amount', 'invoiced_at'])
            ->withTimestamps();
    }
}