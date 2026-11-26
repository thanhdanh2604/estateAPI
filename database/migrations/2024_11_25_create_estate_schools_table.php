<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estate_schools', function (Blueprint $table) {
            $table->bigInteger('estate_id');
            $table->bigInteger('school_id');
            $table->decimal('distance_km', 5, 2);
            $table->primary(['estate_id', 'school_id']);

            $table->foreign('estate_id')
                  ->references('id')
                  ->on('estates')
                  ->onDelete('cascade');
            $table->foreign('school_id')
                  ->references('id')
                  ->on('schools');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estate_schools');
    }
};
