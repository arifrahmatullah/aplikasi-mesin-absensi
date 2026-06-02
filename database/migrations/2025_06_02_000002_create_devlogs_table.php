<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devlogs', function (Blueprint $table) {
            $table->id();
            $table->string('SN', 20)->index();
            $table->string('OP', 50)->nullable();
            $table->string('Object', 100)->nullable();
            $table->unsignedInteger('Cnt')->default(0);
            $table->unsignedInteger('ECnt')->default(0);
            $table->timestamp('OpTime')->nullable();
            $table->timestamps();

            $table->foreign('SN')->references('SN')->on('devices')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devlogs');
    }
};
