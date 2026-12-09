<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('type', 32)->index();
            $table->unsignedSmallInteger('capacity');
            $table->string('floor_location', 100);
            $table->json('facilities')->nullable();
            $table->unsignedInteger('price_per_hour');
            $table->text('description');
            $table->string('photo_path')->nullable();
            $table->string('status', 20)->default('available')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
