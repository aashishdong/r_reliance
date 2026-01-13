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
        // Blogs table indexes
        Schema::table('blogs', function (Blueprint $table) {
            $table->index('status'); // For filtering published/draft
            $table->index('published_date'); // For date sorting
            $table->index('created_at'); // For latest/oldest sorting
            $table->index(['status', 'published_date']); // Composite for published blogs by date
        });

        // Authors table indexes
        Schema::table('authors', function (Blueprint $table) {
            $table->index('created_at'); // For sorting
        });

        // Videos table indexes
        Schema::table('videos', function (Blueprint $table) {
            $table->index('created_at'); // For sorting
        });

        // Books table indexes (additional to existing)
        Schema::table('books', function (Blueprint $table) {
            $table->index('created_at'); // For sorting
            $table->index('publication_year'); // For year filtering
            $table->index('rating'); // For rating sorting
            $table->index(['class', 'subject']); // Composite for class+subject filtering
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['published_date']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['status', 'published_date']);
        });

        Schema::table('authors', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['publication_year']);
            $table->dropIndex(['rating']);
            $table->dropIndex(['class', 'subject']);
        });
    }
};
