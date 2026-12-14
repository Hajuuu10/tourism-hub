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
    Schema::table('destinations', function (Blueprint $table) {
        $table->string('image')->nullable()->after('description');
    });

    Schema::table('cultural_events', function (Blueprint $table) {
        $table->string('image')->nullable()->after('description');
        $table->date('end_date')->nullable()->after('event_date'); // opsional, untuk event multi-hari
    });
}

public function down(): void
{
    Schema::table('destinations', fn (Blueprint $table) => $table->dropColumn('image'));
    Schema::table('cultural_events', fn (Blueprint $table) => $table->dropColumn(['image', 'end_date']));
}
};
