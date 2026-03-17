<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->string('station_id')->unique();   // ID unik stasiun dari API
            $table->string('station_name');           // Nama stasiun cuaca
            $table->string('location')->nullable();   // Deskripsi lokasi (opsional)
            $table->timestamps();                     // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
