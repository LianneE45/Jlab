<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat_ip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perangkat_id')->nullable()->constrained('perangkat_jaringan')->nullOnDelete();
            $table->string('ip_address');
            $table->string('subnet_mask')->default('255.255.255.0');
            $table->string('vlan_segmen')->nullable();
            $table->string('mac_address')->nullable();
            $table->enum('status_ip', ['Terpakai', 'Tersedia', 'Konflik'])->default('Tersedia');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_ip');
    }
};