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
            $table->uuid('id')->primary();
            // اجعل هذه الحقول json لتخزين ترجمات متعددة
            $table->json('title'); 
            $table->string('slug')->unique();
            $table->enum('type', ['API', 'Web System', 'Mobile Backend', 'Microservice']);
            $table->json('brief'); 
            $table->json('technical_challenge'); 
            $table->json('solution'); 
            $table->string('github_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->json('metrics')->nullable();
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
