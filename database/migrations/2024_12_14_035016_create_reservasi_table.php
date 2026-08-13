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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_user'); // Customer yang memesan
            $table->unsignedBigInteger('id_kamar'); // Kamar yang dipesan
            $table->date('tgl_check_in'); // Tanggal check-in
            $table->date('tgl_check_out'); // Tanggal check-out
            $table->enum('status', ['pending', 'dikonfirmasi', 'dibatalkan,', 'selesai'])->default('pending'); // Status reservasi
            $table->timestamps();

            // Foreign keys
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_kamar')->references('id')->on('kamar')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
