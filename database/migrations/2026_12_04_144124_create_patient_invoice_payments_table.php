<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_invoice_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_invoice_id')
                ->constrained('patient_invoices')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('amount');
            $table->string('payment_method'); // کارتخوان، نقدی و ...
            $table->string('tracking_code')->nullable();
            $table->dateTime('paid_at');
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_invoice_payments');
    }
};