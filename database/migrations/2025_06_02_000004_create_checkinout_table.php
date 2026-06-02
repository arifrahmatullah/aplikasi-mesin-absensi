<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkinout', function (Blueprint $table) {
            $table->id();
            $table->string('sn', 20)->index();
            $table->string('employee_id', 20)->index();
            $table->dateTime('checktime');
            // 0=Check In, 1=Check Out, 2=Break Out, 3=Break In, 4=OT In, 5=OT Out
            $table->tinyInteger('checktype')->default(0);
            $table->tinyInteger('verifycode')->default(0);
            $table->string('sensorid', 5)->nullable();
            $table->string('WorkCode', 10)->nullable();
            $table->string('Reserved', 50)->nullable();
            $table->unsignedBigInteger('stamp')->default(0);
            $table->timestamps();

            $table->unique(['sn', 'employee_id', 'checktime', 'checktype']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkinout');
    }
};
