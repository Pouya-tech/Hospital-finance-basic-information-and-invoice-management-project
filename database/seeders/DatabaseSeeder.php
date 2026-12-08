<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Post::factory(30)->create();
        User::factory(1)->create();

        Admission::factory()->count(20)->create();

        // User::factory()->create([
        //     'full_name' => 'pouyaadmin',
        //     'phone' => '09120000000',
        //     'password' => bcrypt('password123'),
        //     'email' => 'murphy@example.com',
        // ]);
    }
}