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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->integer('amount_paid');
            $table->integer('late_fee')->default(0);
            $table->string('for_month'); // Cth: "Februari 2026"
            $table->date('payment_date');
            $table->enum('status', ['lunas', 'belum'])->default('belum');
            $table->foreignId('admin_id')->constrained('users'); // Siapa admin yang nerima
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
