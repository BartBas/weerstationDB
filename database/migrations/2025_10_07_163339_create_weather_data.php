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
        Schema::create('weather_stations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('hardware_id')->unique();
            $table->unsignedBigInteger('user_id');
        });

        Schema::create('weather_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('weather_station_id');
            $table->float('temp');
            $table->float('humidity');
            $table->float('co2');
            $table->timestamp('timestamp');
        });

        Schema::table('weather_stations', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('weather_data', function (Blueprint $table) {
            $table->foreign('weather_station_id')->references('id')->on('weather_stations')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_data');
        Schema::dropIfExists('weather_stations');
    }
};
