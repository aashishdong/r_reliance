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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('class')->nullable();
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->string('author')->nullable();
            $table->string('curriculum_alignment')->nullable();
            $table->text('key_features')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->string('isbn')->nullable()->unique();
            $table->year('publication_year')->nullable();
            $table->string('language')->nullable();
            $table->integer('total_pages')->unsigned()->nullable();
            $table->json('cover_image')->nullable();
            $table->string('pdf_file')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('author_id')->references('id')->on('authors')->onDelete('cascade');
            
            // Adding indexes for performance
            $table->index('title');
            $table->index('subject');
            $table->index('class');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
