<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_cmds', function (Blueprint $table) {
            $table->id();
            $table->string('SN', 20)->index();
            $table->unsignedInteger('CmdOrder');
            $table->longText('CmdContent');
            $table->timestamp('CmdCommitTime')->nullable();
            $table->timestamp('CmdTransTime')->nullable();
            $table->timestamp('CmdOverTime')->nullable();
            $table->integer('CmdReturn')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->foreign('SN')->references('SN')->on('devices')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_cmds');
    }
};
