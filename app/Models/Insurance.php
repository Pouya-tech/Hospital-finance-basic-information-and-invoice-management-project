<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insurance extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'coverage_payment',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'coverage_payment' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeFilterSearch(Builder $query, ?string $search): void
    {
        if (blank($search)) {
            return;
        }

        $search = trim($search);

        $query->where('name', 'like', "%{$search}%");
    }

    public function scopeFilterStatus(Builder $query, ?string $status): void
    {
        if ($status === null || $status === '') {
            return;
        }


        if (in_array($status, ['0', '1'], true)) {
            $query->where('is_active', (bool) $status);
        }
    }
}