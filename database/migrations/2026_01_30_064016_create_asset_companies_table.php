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
        Schema::create('asset_companies', function (Blueprint $table) {
            $table->id();
            // Konten utama
            $table->string('title')->nullable();
            $table->text('summary')->nullable();
            $table->text('description')->nullable();

            // Klasifikasi
            $table->string('type')->nullable();
            $table->string('category')->nullable();
            $table->boolean('is_featured')->default(false);

            // Foto
            $table->json('photos')->nullable();
            $table->string('thumbnail')->nullable();

            // Display optional
            $table->decimal('price', 15, 2)->nullable();
            $table->string('location')->nullable();

            // Status publish
            $table->boolean('is_active')->default(true);

            // Audit
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_companies');
    }
};
