<?php

namespace App\Models;

use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admission;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
   use HasFactory;    

    protected $fillable = [
        'full_name',
        'national_code',
        'birth_date',
        'gender',
        'phone',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }


    /**
     * Scope a query to search patients by full name or national code.
     */
    public function scopeSearch(Builder $query, ?string $search): void
    {
        if (blank($search)) {
            return;
        }

        $query->where(function (Builder $query) use ($search) {
            $query->where('full_name', 'like', "%{$search}%")
                ->orWhere('national_code', 'like', "%{$search}%");
        });
    }

    public function getBirthDateJalalieAttribute(): string
    {

        if (!$this->birth_date) {
            return '-';
        }

        return Verta::instance($this->birth_date)->format('Y/m/d');
    }
}