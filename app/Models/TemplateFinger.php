<?php

namespace App\Models;

use App\Custom\FP;
use Illuminate\Database\Eloquent\Model;

class TemplateFinger extends Model
{
    protected $table = 'template_fingers';
    protected $primaryKey = 'templateid';

    protected $fillable = [
        'userid', 'FingerID', 'Template', 'Valid', 'DelTag', 'SN', 'UTime',
    ];

    protected $casts = [
        'FingerID' => 'integer',
        'Valid'    => 'integer',
        'DelTag'   => 'integer',
        'UTime'    => 'datetime',
    ];

    public static function saveFinger(FP $fp): self
    {
        return self::updateOrCreate(
            ['userid' => $fp->PIN, 'FingerID' => (int) $fp->FID],
            [
                'Template' => $fp->TMP,
                'Valid'    => (int) $fp->Valid,
                'SN'       => $fp->SN,
                'UTime'    => now(),
            ]
        );
    }
}
