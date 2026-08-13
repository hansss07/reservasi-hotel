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
        Schema::create('kamar', function (Blueprint $table) {
            $table->id(); // Kolom id (primary key)
            $table->string('nomor_kamar')->unique(); // Nomor kamar
            $table->enum('type_kamar', ['single', 'double', 'suite']); // Tipe kamar
            $table->double('harga'); // Harga kamar
            $table->enum('status', ['tersedia', 'sudah dipesan', 'perbaikan'])->default('tersedia'); // Status kamar
            $table->text('deskripsi')->nullable(); // Deskripsi kamar
            $table->string('foto',)->nullable(); // Path untuk foto kamar
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
