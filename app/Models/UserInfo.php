<?php

namespace App\Models;

use App\Custom\UserInfo as UserInfoDTO;
use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    protected $table = 'user_infos';
    protected $primaryKey = 'userid';

    protected $fillable = [
        'badgenumber', 'name', 'nim', 'Password', 'Card', 'Gender',
        'Birthday', 'defaultdeptid', 'Privilege', 'AccGroup',
        'TimeZones', 'SN',
    ];

    public static function saveUser(UserInfoDTO $dto): self
    {
        return self::updateOrCreate(
            ['badgenumber' => $dto->PIN, 'SN' => $dto->SN],
            [
                'name'      => $dto->Name,
                'Password'  => $dto->Passwd,
                'Card'      => $dto->Card,
                'Privilege' => (int) $dto->Pri,
                'AccGroup'  => $dto->Grp,
                'TimeZones' => $dto->TZ,
            ]
        );
    }

    public static function getUser(string $SN, string $badgenumber): ?self
    {
        return self::where('SN', $SN)->where('badgenumber', $badgenumber)->first();
    }
}
