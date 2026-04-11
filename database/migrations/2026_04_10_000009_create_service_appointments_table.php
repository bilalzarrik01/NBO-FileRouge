<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->unique();
            $table->enum('service_type', ['subscription', 'recharge', 'support']);
            $table->string('subject');
            $table->date('appointment_date');
            $table->time('appointment_time')->nullable();
            $table->enum('status', ['requested', 'approved', 'completed', 'rejected'])->default('requested');
            $table->text('notes')->nullable();
            $table->json('documents')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_appointments');
    }
};
