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
        Schema::create('prayer_attendances', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id', 20)->index();
            $table->string('prayer_name', 10);         // subuh|dzuhur|ashar|maghrib|isya
            $table->date('date')->index();
            $table->datetime('check_time');
            $table->string('sn', 20)->nullable();
            $table->timestamps();

            // Satu mahasiswa hanya bisa absen 1x per waktu sholat per hari
            $table->unique(['employee_id', 'prayer_name', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_attendances');
    }
};
