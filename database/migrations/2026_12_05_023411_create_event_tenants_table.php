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
        Schema::create('event_tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cultural_event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('umkm_merchant_id')->constrained()->cascadeOnDelete();
            $table->string('booth_no', 10)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
            $table->unique(['cultural_event_id', 'umkm_merchant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_tenants');
    }
};
