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
        Schema::table('general_landings', function (Blueprint $table) {
            $table->string('start_day')->nullable();
            $table->string('end_day')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_landings', function (Blueprint $table) {
            $table->dropColumn(['start_day', 'end_day']);
        });
    }
};
