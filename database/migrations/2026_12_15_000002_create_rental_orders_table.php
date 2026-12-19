<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tourist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rental_item_id')->constrained()->cascadeOnDelete();
            $table->string('rental_code')->unique();
            $table->date('rental_date');
            $table->unsignedSmallInteger('duration')->default(1);
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedInteger('total_amount')->default(0);
            $table->enum('status', ['booked', 'picked_up', 'returned', 'cancelled'])->default('booked');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_orders');
    }
};
