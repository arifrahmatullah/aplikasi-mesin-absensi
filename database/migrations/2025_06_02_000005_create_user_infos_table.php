<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_infos', function (Blueprint $table) {
            $table->increments('userid');
            $table->string('badgenumber', 20)->nullable()->index();
            $table->string('name', 100)->nullable();
            $table->string('Password', 50)->nullable();
            $table->string('Card', 50)->nullable();
            $table->string('Gender', 10)->nullable();
            $table->date('Birthday')->nullable();
            $table->unsignedSmallInteger('defaultdeptid')->default(1);
            $table->tinyInteger('Privilege')->default(0);
            $table->string('AccGroup', 50)->nullable();
            $table->string('TimeZones', 100)->nullable();
            $table->string('SN', 20)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_infos');
    }
};
