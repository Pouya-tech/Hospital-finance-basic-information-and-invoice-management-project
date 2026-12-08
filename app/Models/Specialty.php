<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    protected $fillable = ['name', 'share_percent', 'is_active'];

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'specialty_id');
    }

    public function scopeActive(EloquentBuilder $query)
    {
        return $query->where('is_active', true);
    }

    protected static function booted(): void
    {
        static::creating(function (Specialty $specialty) {
            // customizable logics will be written here
        });
    }
}