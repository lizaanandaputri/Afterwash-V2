<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('transaction_id')->nullable()->after('id')
                ->constrained('transactions')->nullOnDelete();
            $table->unsignedBigInteger('order_detail_id')->nullable()->change();
            $table->decimal('amount', 10, 2)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transaction_id');
        });
    }
};