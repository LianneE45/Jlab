<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perangkat_id')->constrained('perangkat_jaringan')->cascadeOnDelete();
            $table->string('ip_diperiksa');
            $table->enum('status_hasil', ['Reachable', 'Unreachable', 'Packet Loss']);
            $table->integer('waktu_respon_ms')->nullable();
            $table->string('catatan_pemeriksaan')->nullable();
            $table->dateTime('waktu_periksa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pemeriksaan');
    }
};