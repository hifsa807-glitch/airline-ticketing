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
    Schema::table('flights', function (Blueprint $table) {
        $table->integer('total_seats')->default(150)->after('price');
        $table->integer('available_seats')->default(150)->after('total_seats');
    });
}

public function down(): void
{
    Schema::table('flights', function (Blueprint $table) {
        $table->dropColumn(['total_seats', 'available_seats']);
    });
}
};
