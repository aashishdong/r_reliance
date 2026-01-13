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
        Schema::create('content_versions', function (Blueprint $table) {
            $table->id();
            $table->string('versionable_type');
            $table->unsignedBigInteger('versionable_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('version_number');
            $table->json('content');
            $table->string('change_summary')->nullable();
            $table->timestamps();

            $table->index(['versionable_type', 'versionable_id']);
            $table->index('version_number');
            $table->index('created_at');
        });

        // Add scheduling fields to blogs table
        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (!Schema::hasColumn('blogs', 'scheduled_at')) {
                    $table->timestamp('scheduled_at')->nullable();
                }
                if (!Schema::hasColumn('blogs', 'is_scheduled')) {
                    $table->boolean('is_scheduled')->default(false);
                }
            });
        }

        // Add scheduling fields to videos table
        if (Schema::hasTable('videos')) {
            Schema::table('videos', function (Blueprint $table) {
                if (!Schema::hasColumn('videos', 'scheduled_at')) {
                    $table->timestamp('scheduled_at')->nullable();
                }
                if (!Schema::hasColumn('videos', 'is_scheduled')) {
                    $table->boolean('is_scheduled')->default(false);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_versions');

        if (Schema::hasTable('blogs')) {
            Schema::table('blogs', function (Blueprint $table) {
                if (Schema::hasColumn('blogs', 'scheduled_at')) {
                    $table->dropColumn('scheduled_at');
                }
                if (Schema::hasColumn('blogs', 'is_scheduled')) {
                    $table->dropColumn('is_scheduled');
                }
            });
        }

        if (Schema::hasTable('videos')) {
            Schema::table('videos', function (Blueprint $table) {
                if (Schema::hasColumn('videos', 'scheduled_at')) {
                    $table->dropColumn('scheduled_at');
                }
                if (Schema::hasColumn('videos', 'is_scheduled')) {
                    $table->dropColumn('is_scheduled');
                }
            });
        }
    }
};
