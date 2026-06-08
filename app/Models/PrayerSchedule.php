<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerSchedule extends Model
{
    protected $primaryKey = 'date';
    protected $keyType    = 'string';
    public $incrementing  = false;

    protected $fillable = ['date', 'subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];

    public static array $names = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];

    public static array $labels = [
        'subuh'   => 'Subuh',
        'dzuhur'  => 'Dzuhur',
        'ashar'   => 'Ashar',
        'maghrib' => 'Maghrib',
        'isya'    => 'Isya',
    ];
}
