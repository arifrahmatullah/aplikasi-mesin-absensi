<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrayerAttendance extends Model
{
    protected $fillable = [
        'employee_id', 'nim', 'nama_mahasiswa', 'match_score',
        'prayer_name', 'date', 'check_time', 'sn',
    ];

    protected $casts = [
        'date'       => 'date',
        'check_time' => 'datetime',
    ];

    public function userInfo(): BelongsTo
    {
        return $this->belongsTo(UserInfo::class, 'employee_id', 'badgenumber');
    }

    public function label(): string
    {
        return PrayerSchedule::$labels[$this->prayer_name] ?? $this->prayer_name;
    }
}
