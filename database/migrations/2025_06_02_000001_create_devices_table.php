<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->string('SN', 20)->primary();
            $table->string('DeviceName', 50)->nullable();
            $table->string('IPAddress', 50)->nullable();
            $table->string('Platform', 50)->nullable();
            $table->string('FWVersion', 50)->nullable();
            $table->string('Language', 50)->nullable();

            $table->tinyInteger('State')->default(0);
            $table->string('Encrypt', 20)->default('None');
            $table->timestamp('LastActivity')->nullable();

            // Stamp values — used for resume-based data sync
            $table->string('LogStamp', 50)->default('None');
            $table->string('OpLogStamp', 50)->default('None');
            $table->string('AttPhotoStamp', 50)->default('None');

            // Transmission config
            $table->string('TransTimes', 100)->default('00:00;14:05');
            $table->unsignedSmallInteger('TransInterval')->default(1);
            $table->string('TransFlag', 100)->default('TransData AttLog OpLog AttPhoto');

            // Device capabilities
            $table->unsignedInteger('UserCount')->default(0);
            $table->unsignedInteger('FPCount')->default(0);
            $table->unsignedInteger('TransactionCount')->default(0);
            $table->unsignedInteger('MaxFingerCount')->default(0);
            $table->unsignedInteger('MaxAttLogCount')->default(0);
            $table->string('PushVersion', 20)->nullable();
            $table->string('PushOptionsFlag', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
