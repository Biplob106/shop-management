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
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('work_type');
            $table->boolean('day_shift')->default(false)->after('date');
            $table->boolean('night_shift')->default(false)->after('day_shift');
            $table->boolean('half_day')->default(false)->after('night_shift');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['day_shift', 'night_shift', 'half_day']);
            $table->enum('work_type', ['day', 'night', 'half', 'day_night'])->default('day');
        });
    }
};
