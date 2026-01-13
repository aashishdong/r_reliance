<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('impact_stats', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('value');

            $table->string('icon')->nullable();
            $table->string('display_order')->default(0);


            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('impact_stats');
    }
};
