<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_fingers', function (Blueprint $table) {
            $table->increments('templateid');
            $table->unsignedInteger('userid');
            $table->smallInteger('FingerID')->default(0);
            $table->longText('Template')->nullable();
            $table->smallInteger('Valid')->default(1);
            $table->smallInteger('DelTag')->default(0);
            $table->string('SN', 20)->nullable()->index();
            $table->timestamp('UTime')->nullable();
            $table->timestamps();

            $table->unique(['userid', 'FingerID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_fingers');
    }
};
