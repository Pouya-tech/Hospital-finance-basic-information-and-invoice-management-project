<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surgery_doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();

            // درصد سهم پزشک (در زمان ثبت)
            $table->decimal('share_percent', 5, 2);

            // مبلغ محاسبه‌شده سهم پزشک
            $table->decimal('share_amount', 15, 2);

            // جلوگیری از ثبت تکراری یک پزشک در یک جراحی یکسان
            $table->unique(['surgery_id', 'doctor_id']);

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surgery_doctors');
    }
};