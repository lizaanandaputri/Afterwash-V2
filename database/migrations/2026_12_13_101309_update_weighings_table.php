<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weighings', function (Blueprint $table) {
            $table->foreignId('order_id')->unique()
                ->constrained('orders')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->decimal('berat_kg', 8, 2);
            $table->text('catatan')->nullable();
            $table->dateTime('waktu_timbang')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('weighings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_id');
            $table->dropConstrainedForeignId('admin_id');
            $table->dropColumn(['berat_kg', 'catatan', 'waktu_timbang']);
        });
    }
};