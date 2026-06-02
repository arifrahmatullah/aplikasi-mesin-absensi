<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->integer('TZAdj')->default(7)->after('TransFlag');
            $table->string('AlgVer', 20)->nullable()->after('FWVersion');
            $table->string('FPVersion', 20)->nullable()->after('AlgVer');
            $table->string('OEMVendor', 50)->nullable()->after('Platform');
            $table->string('MainTime', 30)->nullable()->after('LastActivity');
            $table->unsignedInteger('FlashSize')->default(0)->after('MaxAttLogCount');
            $table->unsignedInteger('FreeFlashSize')->default(0)->after('FlashSize');
            $table->string('VOLUME', 10)->nullable()->after('FreeFlashSize');
            $table->string('DtFmt', 20)->nullable()->after('VOLUME');
            $table->tinyInteger('IsTFT')->default(0)->after('DtFmt');
            $table->tinyInteger('Brightness')->default(0)->after('IsTFT');
            $table->string('BackupDev', 50)->nullable()->after('Brightness');
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn([
                'TZAdj', 'AlgVer', 'FPVersion', 'OEMVendor', 'MainTime',
                'FlashSize', 'FreeFlashSize', 'VOLUME', 'DtFmt',
                'IsTFT', 'Brightness', 'BackupDev',
            ]);
        });
    }
};
