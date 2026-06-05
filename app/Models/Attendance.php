<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'checkinout';

    protected $fillable = [
        'sn', 'employee_id', 'checktime', 'checktype',
        'verifycode', 'sensorid', 'WorkCode', 'Reserved', 'stamp',
    ];

    protected $casts = [
        'checktime' => 'datetime',
        'checktype' => 'integer',
        'verifycode' => 'integer',
        'stamp' => 'integer',
    ];

    // Status labels
    public static array $statusLabels = [
        0 => 'Masuk',
        1 => 'Pulang',
        2 => 'Istirahat Keluar',
        3 => 'Istirahat Masuk',
        4 => 'Lembur Masuk',
        5 => 'Lembur Pulang',
    ];

    public function statusLabel(): string
    {
        return self::$statusLabels[$this->checktype] ?? 'Unknown';
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'sn', 'SN');
    }

    public function userInfo(): BelongsTo
    {
        return $this->belongsTo(UserInfo::class, 'employee_id', 'badgenumber');
    }
}
