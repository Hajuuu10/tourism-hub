<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->enum('payment_method', ['cash', 'bank_transfer', 'ewallet', 'qris'])->default('cash')->after('total_amount');
            $table->string('payment_channel', 30)->nullable()->after('payment_method'); // BCA, GoPay, dst.
            $table->enum('payment_status', ['unpaid', 'waiting', 'paid'])->default('unpaid')->after('payment_channel');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_channel', 'payment_status', 'paid_at']);
        });
    }
};
