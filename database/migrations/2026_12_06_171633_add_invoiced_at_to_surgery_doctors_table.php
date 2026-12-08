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
        Schema::table('surgery_doctors', function (Blueprint $table) {
            $table->timestamp('invoiced_at')->nullable()->after('share_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surgery_doctors', function (Blueprint $table) {
            $table->dropColumn('invoiced_at');
        });
    }
};