<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_invoices', function (Blueprint $table) {
            $table->id();
            // هر پرونده در این نسخه حداکثر یک صورتحساب دارد
            $table->foreignId('admission_id')
                ->unique()
                ->constrained('admissions')
                ->cascadeOnDelete();

            $table->string('invoice_number')->unique();

  
            $table->unsignedBigInteger('services_total')->default(0);
            $table->unsignedBigInteger('insurance_amount')->default(0);
            $table->unsignedBigInteger('surgery_total')->default(0);
            $table->unsignedBigInteger('patient_amount')->default(0);

        
            $table->string('status')->default('unpaid');

            $table->dateTime('issued_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_invoices');
    }
};