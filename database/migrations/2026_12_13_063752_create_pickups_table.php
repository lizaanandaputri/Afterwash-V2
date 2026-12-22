<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->unique()
                ->constrained('orders')->cascadeOnDelete();

            $table->foreignId('admin_id')
                ->nullable()->constrained('users')->nullOnDelete();

            $table->dateTime('jadwal_jemput');
            $table->dateTime('tanggal_diambil')->nullable();

            $table->enum('status_jemput', [
                'menunggu',
                'ditugaskan',
                'dalam_perjalanan',
                'berhasil',
                'gagal'
            ])->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickups');
    }
};