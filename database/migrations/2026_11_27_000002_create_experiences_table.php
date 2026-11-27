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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('period');
            $table->string('company');
            $table->string('role');
            $table->text('summary')->nullable();
            $table->json('sections')->nullable();
            $table->string('icon')->default('fa-solid fa-briefcase');
            $table->string('icon_style')->nullable();
            $table->integer('photo_count')->default(0);
            $table->string('button_label');
            $table->string('button_icon')->default('fa-solid fa-images');
            $table->string('certificate_pdf')->nullable();
            $table->string('certificate_label')->nullable();
            $table->json('photos')->nullable();
            $table->longText('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
