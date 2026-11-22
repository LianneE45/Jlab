<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insiden_jaringan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket')->unique();
            $table->foreignId('perangkat_id')->constrained('perangkat_jaringan')->cascadeOnDelete();
            $table->string('judul_gangguan');
            $table->text('deskripsi_gangguan');
            $table->enum('tingkat_keparahan', ['Low', 'Medium', 'High', 'Critical'])->default('Medium');
            $table->enum('status_insiden', ['Open', 'In Progress', 'Resolved'])->default('Open');
            $table->text('tindakan_pemulihan')->nullable();
            $table->dateTime('waktu_kejadian');
            $table->dateTime('waktu_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insiden_jaringan');
    }
};