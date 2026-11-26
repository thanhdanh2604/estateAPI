<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estate_amenities', function (Blueprint $table) {
            $table->bigInteger('estate_id');
            $table->bigInteger('amenity_id');
            $table->primary(['estate_id', 'amenity_id']);

            $table->foreign('estate_id')
                  ->references('id')
                  ->on('estates')
                  ->onDelete('cascade');
            $table->foreign('amenity_id')
                  ->references('id')
                  ->on('amenities');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estate_amenities');
    }
};
