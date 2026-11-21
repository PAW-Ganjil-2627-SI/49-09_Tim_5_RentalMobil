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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('unit'); // Nama/model mobil, misal: Avanza, Brio
            $table->string('nopol')->unique(); // Nomor polisi unik, misal: D 1234 ABC
            $table->string('merk'); // Merek pabrikan, misal: Toyota, Honda
            $table->year('tahun'); // Tahun pembuatan, misal: 2023
            $table->enum('transmisi', ['Manual', 'Automatic']); // Pilihan transmisi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};