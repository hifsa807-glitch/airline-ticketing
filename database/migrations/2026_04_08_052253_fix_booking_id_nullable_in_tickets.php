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
    Schema::table('tickets', function (Blueprint $table) {
        $table->unsignedBigInteger('booking_id')->nullable()->change();
        $table->string('ticket_number')->nullable()->change();
        $table->string('passenger_name')->nullable()->change();
        $table->string('passenger_email')->nullable()->change();
        $table->integer('seats_booked')->nullable()->change();
        $table->decimal('total_price', 10, 2)->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('tickets', function (Blueprint $table) {
        //
    });
}
};
