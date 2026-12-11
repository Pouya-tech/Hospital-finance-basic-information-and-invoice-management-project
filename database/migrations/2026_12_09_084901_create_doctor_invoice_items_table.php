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
        Schema::create('doctor_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('surgery_doctor_id')->constrained('surgery_doctors')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->timestamps();

            // جلوگیری از ثبت مجدد یک سهم در یک یا چند صورتحساب
            $table->unique('surgery_doctor_id');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_invoice_items');
    }
};