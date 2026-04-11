<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_line_stop', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_line_id')->constrained('transport_lines')->cascadeOnDelete();
            $table->foreignId('transport_stop_id')->constrained('transport_stops')->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->unsignedSmallInteger('estimated_minutes')->nullable();
            $table->boolean('is_main')->default(false);
            $table->timestamps();

            $table->unique(['transport_line_id', 'position']);
            $table->unique(['transport_line_id', 'transport_stop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_line_stop');
    }
};
