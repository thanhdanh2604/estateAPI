<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estates', function (Blueprint $table) {
            $table->bigInteger('id')->primary();
            $table->string('code', 20)->unique();
            $table->string('title', 255);
            $table->enum('property_type', ['apartment', 'house', 'townhouse', 'villa']);
            $table->string('district', 100);
            $table->text('address');
            $table->bigInteger('price_vnd');
            $table->decimal('area_m2', 8, 2);
            $table->smallInteger('bedrooms');
            $table->smallInteger('bathrooms');
            $table->enum('status', ['available', 'reserved', 'sold']);
            $table->string('legal_status', 30);
            $table->string('direction', 30)->nullable();
            $table->string('furnishing', 20)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->date('listed_at');

            $table->index('status');
            $table->index('property_type');
            $table->index('district');
            $table->index('price_vnd');
            $table->index('area_m2');
            $table->index(['latitude', 'longitude']);
            $table->index('listed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estates');
    }
};
