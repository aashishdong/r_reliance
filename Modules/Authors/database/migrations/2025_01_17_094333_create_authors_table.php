<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tag')->nullable();
            $table->text('bio')->nullable(); // About author
            $table->string('linkedin_profile')->nullable();
            $table->string('website')->nullable(); // Added website
            $table->string('contact')->nullable();
            $table->string('email')->nullable(); // Removed unique constraint or keep if needed, but made nullable as per request
            $table->string('photo')->nullable();
            
            // Additional Details
            $table->integer('books_published')->nullable(); // Changed to integer
            // Removed awards_won
            $table->text('achievements_recognition')->nullable();
            $table->text('published_works')->nullable(); // This is the 'Published books - list'
            
            $table->string('slug')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('deleted_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
