<?php

namespace Database\Factories;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Insurance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Admission>
 */
class AdmissionFactory extends Factory
{
    protected $model = Admission::class;

    public function definition(): array
    {
        return [
            'patient_id' => \App\Models\Patient::factory(),
            'insurance_id' => \App\Models\Insurance::factory(),
            
            'admission_number' => 'ADM-' . fake()->unique()->numerify('#####'),
            'admitted_at' => now(),
            
            'status' => 'admitted', // این خط را اضافه کن
            
            'description' => fake()->sentence(),
        ];
    }
}