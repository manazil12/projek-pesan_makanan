<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'nama_pelanggan')) {
                $table->string('nama_pelanggan')->nullable()->after('kode_order');
            }

            $table->string('metode_pembayaran')->default('cod')->after('status');
            $table->string('status_pembayaran')->default('unpaid')->after('metode_pembayaran');
            $table->string('reference_code')->nullable()->after('status_pembayaran');
            $table->string('payment_url')->nullable()->after('reference_code');
            $table->timestamp('paid_at')->nullable()->after('payment_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [
                'metode_pembayaran',
                'status_pembayaran',
                'reference_code',
                'payment_url',
                'paid_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};