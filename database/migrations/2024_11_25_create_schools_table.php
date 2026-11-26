<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->bigInteger('id')->primary();
            $table->string('name', 255);
            $table->enum('level', ['preschool', 'primary', 'secondary', 'high']);
            $table->string('district', 100);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->index('level');
            $table->index('district');
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
