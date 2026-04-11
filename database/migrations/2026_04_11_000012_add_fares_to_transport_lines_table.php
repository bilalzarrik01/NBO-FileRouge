<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_lines', function (Blueprint $table) {
            $table->decimal('fare_single', 8, 2)->default(3)->after('color');
            $table->decimal('fare_day_pass', 8, 2)->default(7)->after('fare_single');
            $table->decimal('fare_student', 8, 2)->default(2)->after('fare_day_pass');
        });
    }

    public function down(): void
    {
        Schema::table('transport_lines', function (Blueprint $table) {
            $table->dropColumn(['fare_single', 'fare_day_pass', 'fare_student']);
        });
    }
};
