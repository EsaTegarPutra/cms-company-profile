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
        Schema::create('about_landings', function (Blueprint $table) {
            $table->id();
            $table->string('header')->nullable();
            $table->text(column: 'description')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('quote_text')->nullable();
            $table->string('quote_author')->nullable();
            $table->text('picture_1')->nullable();
            $table->text('picture_2')->nullable();
            $table->text('picture_3')->nullable();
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
        Schema::dropIfExists('about_landings');
    }
};
