<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat_jaringan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_perangkat')->unique();
            $table->string('nama_perangkat');
            $table->enum('jenis_perangkat', ['Router', 'Switch', 'Access Point', 'Server', 'PC', 'Kabel/Panel']);
            $table->string('merek_model');
            $table->string('lokasi');
            $table->enum('status_konektivitas', ['Online', 'Offline', 'Unknown'])->default('Unknown');
            $table->enum('status_fungsi', ['Normal', 'Gangguan Layanan', 'Maintenance'])->default('Normal');
            $table->text('catatan_konfigurasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat_jaringan');
    }
};