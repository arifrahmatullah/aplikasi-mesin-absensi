<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceLog extends Model
{
    protected $table = 'devlogs';

    protected $fillable = [
        'SN', 'OP', 'Object', 'Cnt', 'ECnt', 'OpTime',
    ];

    protected $casts = [
        'OpTime' => 'datetime',
        'Cnt'    => 'integer',
        'ECnt'   => 'integer',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class, 'SN', 'SN');
    }
}
