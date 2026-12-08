<?php

namespace App\Models;

use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Admission extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'patient_id',
        'insurance_id',
        'admission_number',
        'admitted_at',
        'discharged_at',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'admitted_at' => 'datetime',
            'discharged_at' => 'datetime',
        ];
    }

    // Every admission belongs to one patient
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
    // Every admission belongs to one isurance
    public function insurance(): BelongsTo
    {
        return $this->belongsTo(Insurance::class);
    }
    // Every admission belongs to many services
    public function services(): HasMany
    {
        return $this->hasMany(AdmissionService::class);
    }

    // Every admission belongs to many services
    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class);
    }

    //   // Every admission HasOne PatientInvoice
    public function invoice()
    {
        return $this->hasOne(PatientInvoice::class);
    }


    //  search filter scoop for admission page
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search) {
            $query->where('admission_number', 'like', "%{$search}%")
                // جستجو روی نام بیمار از طریق رابطه patient
                ->orWhereHas('patient', function (Builder $query) use ($search) {
                    $query->where('full_name', 'like', "%{$search}%");
                });
        });
    }

    // start: adpter the solar calender to jalali 
    public function getAdmittedAtJalalieAttribute(): string
    {
        return $this->toJalaliDate($this->admitted_at);
    }

    public function getTotalServicesCostAttribute(): float
    {
        return (float) $this->services->sum('total_price');
    }

    public function getDischargedAtJalalieAttribute(): string
    {
        return $this->toJalaliDate($this->discharged_at);
    }

    private function toJalaliDate($date): string
    {
        if (!$date) {
            return '—';
        }

        return Verta::instance($date)->format('Y/m/d');
    }

    // end: adpter the solar calender to jalali
    public function getInsuranceCoveredAmountAttribute(): float
    {
        return (float) $this->total_services_cost;
    }

    public function getInsuranceShareAttribute(): float
    {
        // isurance coverage_percent (if it didnt have isurance we apply 0 percent
        $coveragePayment = (float) ($this->insurance?->coverage_payment ?? 0);

        return round(($this->insurance_covered_amount * $coveragePayment) / 100);
    }

    // Calculate patient share
    public function getPatientShareAttribute(): float
    {
        $patientShare = $this->total_services_cost - $this->insurance_share;

        return max(0.0, round($patientShare));

        // return max(0, $this->total_sevices_cost - $this->insurance_share);
    }
}