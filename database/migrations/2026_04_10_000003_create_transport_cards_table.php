<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('card_number')->unique();
            $table->string('holder_name');
            $table->enum('card_type', ['standard', 'student', 'monthly'])->default('standard');
            $table->enum('status', ['active', 'blocked', 'lost'])->default('active');
            $table->decimal('balance', 10, 2)->default(0);
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('last_recharged_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_cards');
    }
};
