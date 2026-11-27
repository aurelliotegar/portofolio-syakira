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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('meta')->nullable();
            $table->string('category')->index();
            $table->string('category_name')->nullable();
            $table->string('image');
            $table->integer('photo_count')->default(0);
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->json('tags')->nullable();
            $table->json('photos')->nullable();
            $table->json('groups')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
