<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Biaya jemput disimpan per pesanan (dihitung saat customer memesan)
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('jarak_km', 5, 2)->default(0)->after('catatan');
            $table->decimal('biaya_jemput', 10, 2)->default(0)->after('jarak_km');
        });

        // order_details menjadi rincian isi pesanan
        Schema::table('order_details', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->after('id')
                ->constrained('orders')->cascadeOnDelete();
            $table->decimal('harga_satuan', 10, 2)->default(0)->after('service_id');
            $table->decimal('quantity', 8, 2)->default(0)->change();
            $table->decimal('subtotal', 10, 2)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_id');
            $table->dropColumn('harga_satuan');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['jarak_km', 'biaya_jemput']);
        });
    }
};