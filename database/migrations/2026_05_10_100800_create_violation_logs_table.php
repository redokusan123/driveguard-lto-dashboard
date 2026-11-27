<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('violation_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->constrained()->onDelete('cascade');
        $table->string('violation_type'); // Microsleep, Yawning, Nodding
        $table->decimal('gps_latitude', 10, 8);
        $table->decimal('gps_longitude', 11, 8);
        $table->decimal('speed', 5, 2); // Speed in km/h
        $table->timestamp('recorded_at');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violation_logs');
    }
};
