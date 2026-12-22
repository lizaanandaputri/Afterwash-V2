<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->unique()
                ->constrained('orders')->cascadeOnDelete();

            $table->foreignId('admin_id')
                ->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('address_id')
                ->constrained('addresses')->restrictOnDelete();

            $table->dateTime('jadwal_antar')->nullable();
            $table->dateTime('tanggal_diterima')->nullable();

            $table->string('nama_penerima', 100)->nullable();

            $table->enum('status_antar', [
                'menunggu',
                'ditugaskan',
                'dalam_perjalanan',
                'berhasil',
                'gagal'
            ])->default('menunggu');

            $table->string('bukti_terima', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};