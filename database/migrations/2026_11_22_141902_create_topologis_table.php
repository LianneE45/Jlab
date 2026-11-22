<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topologi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_segmen');
            $table->foreignId('perangkat_asal_id')->constrained('perangkat_jaringan')->cascadeOnDelete();
            $table->string('port_asal');
            $table->foreignId('perangkat_tujuan_id')->constrained('perangkat_jaringan')->cascadeOnDelete();
            $table->string('port_tujuan');
            $table->enum('media_koneksi', ['UTP Cat5e', 'UTP Cat6', 'Fiber Optic', 'Wireless']);
            $table->string('bandwidth')->nullable();
            $table->enum('status_link', ['Up', 'Down'])->default('Up');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topologi');
    }
};