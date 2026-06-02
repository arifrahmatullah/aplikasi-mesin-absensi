<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceCmd extends Model
{
    protected $fillable = [
        'SN', 'CmdOrder', 'CmdContent',
        'CmdCommitTime', 'CmdTransTime', 'CmdOverTime',
        'CmdReturn', 'user_id',
    ];

    protected $casts = [
        'CmdCommitTime' => 'datetime',
        'CmdTransTime'  => 'datetime',
        'CmdOverTime'   => 'datetime',
        'CmdReturn'     => 'integer',
    ];

    // Get the next pending command for a device (not yet transmitted)
    public static function pending(string $deviceId): ?self
    {
        return self::where('SN', $deviceId)
            ->whereNull('CmdTransTime')
            ->orderBy('CmdOrder')
            ->first();
    }

    // Enqueue a new command for a device
    public static function setCmd(string $deviceId, string $cmd): self
    {
        $lastOrder = self::where('SN', $deviceId)->max('CmdOrder') ?? 0;

        return self::create([
            'SN'            => $deviceId,
            'CmdOrder'      => $lastOrder + 1,
            'CmdContent'    => $cmd,
            'CmdCommitTime' => now(),
        ]);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'SN', 'SN');
    }
}
