<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_id')->unique()
                ->constrained('transactions')->cascadeOnDelete();

            $table->string('nomor_struk', 50)->unique();
            $table->dateTime('tanggal_cetak');
            $table->string('file_struk', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};