<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_items', function (Blueprint $table) {
            $table->id();
            // Barang sewa dimiliki oleh SALAH SATU: objek wisata atau event
            $table->foreignId('destination_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('cultural_event_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('rental_type', ['motor', 'sepeda', 'kamera', 'peralatan', 'lainnya'])->default('lainnya');
            $table->unsignedInteger('price')->default(0);
            $table->enum('price_unit', ['jam', 'hari'])->default('hari');
            $table->unsignedInteger('stock')->default(0);
            $table->string('photo')->nullable();
            $table->string('pickup_location');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_items');
    }
};
