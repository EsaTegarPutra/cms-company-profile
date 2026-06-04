<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asset_companies', function (Blueprint $table) {
            $table->enum('discount_type', ['percentage', 'fixed'])->nullable();
            $table->decimal('discount_value', 15, 2)->nullable();
            $table->date('discount_start')->nullable();
            $table->date('discount_end')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_companies', function (Blueprint $table) {
            $table->dropColumn(['discount_type', 'discount_value', 'discount_start', 'discount_end']);
        });
    }
};
