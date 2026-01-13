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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->unsignedBigInteger('author_id');
            $table->string('blog_name');
            $table->string('tag')->nullable();
            $table->date('published_date')->nullable();
            $table->string('writer_name')->nullable();
            $table->longText('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('image')->nullable();
            $table->string('file')->nullable();
            $table->integer('status')->default(1);
            $table->string('tags')->nullable();
            $table->string('deleted_at')->nullable();

            $table->timestamps();
            
            
            // Adding index for performance
            $table->index('blog_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
