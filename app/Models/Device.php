<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $primaryKey = 'SN';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'SN', 'DeviceName', 'IPAddress', 'Platform', 'FWVersion', 'Language',
        'State', 'Encrypt', 'LastActivity',
        'LogStamp', 'OpLogStamp', 'AttPhotoStamp',
        'TransTimes', 'TransInterval', 'TransFlag',
        'UserCount', 'FPCount', 'TransactionCount',
        'MaxFingerCount', 'MaxAttLogCount',
        'PushVersion', 'PushOptionsFlag',
    ];

    protected $casts = [
        'LastActivity' => 'datetime',
        'State' => 'integer',
        'TransInterval' => 'integer',
        'UserCount' => 'integer',
        'FPCount' => 'integer',
        'TransactionCount' => 'integer',
    ];

    public function isOnline(): bool
    {
        return $this->LastActivity && $this->LastActivity->diffInMinutes(now()) < 2;
    }

    public function cmds(): HasMany
    {
        return $this->hasMany(DeviceCmd::class, 'SN', 'SN');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DeviceLog::class, 'SN', 'SN');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'sn', 'SN');
    }
}
