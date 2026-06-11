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
        Schema::table('prayer_attendances', function (Blueprint $table) {
            $table->string('nim', 20)->nullable()->after('employee_id');
            $table->string('nama_mahasiswa')->nullable()->after('nim');
            $table->unsignedTinyInteger('match_score')->nullable()->after('nama_mahasiswa');
        });

        Schema::table('user_infos', function (Blueprint $table) {
            $table->string('nim', 20)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('prayer_attendances', function (Blueprint $table) {
            $table->dropColumn(['nim', 'nama_mahasiswa', 'match_score']);
        });
        Schema::table('user_infos', function (Blueprint $table) {
            $table->dropColumn('nim');
        });
    }
};
