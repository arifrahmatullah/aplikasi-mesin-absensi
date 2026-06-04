<?php

namespace App\Custom;

use App\Models\Device;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DeviceOptions
{
    private string $SN;
    private string $pushVersion;
    private string $deviceInfo;

    private int    $AttLogStamp;
    private int    $OperLogStamp;
    private int    $AttPhotoStamp;

    private int    $ErrorDelay;
    private int    $Delay;
    private string $TransTimes;
    private int    $TransInterval;
    private string $TransFlag;
    private int    $TimeZone;
    private int    $Realtime;
    private string $Encrypt;

    public function __construct(Request $request)
    {
        $this->SN          = $request->input('SN', '');
        $this->pushVersion = $request->input('pushver', '');
        $this->deviceInfo  = $request->input('INFO', '');

        $device = Device::find($this->SN);

        $this->AttLogStamp   = $device ? (int) $device->LogStamp     : 0;
        $this->OperLogStamp  = $device ? (int) $device->OpLogStamp   : 0;
        $this->AttPhotoStamp = $device ? (int) $device->AttPhotoStamp : 0;

        $this->ErrorDelay    = 30;
        $this->Delay         = 10;
        $this->TransTimes    = $device ? $device->TransTimes    : '00:00;14:05';
        $this->TransInterval = $device ? (int) $device->TransInterval : 1;
        $this->TransFlag     = $device ? $device->TransFlag     : 'TransData AttLog OpLog AttPhoto';
        $this->TimeZone      = $device
            ? (int) $device->TZAdj
            : Carbon::now(config('app.timezone'))->offsetHours;
        $this->Realtime      = 1;
        $this->Encrypt       = 'None';
    }

    public function getOptions(): string
    {
        $device         = Device::find($this->SN);
        $userInfoStamp  = $device?->UserInfoStamp;   // null = jangan push, 0 = push semua

        $response = "GET OPTION FROM: {$this->SN}\r\n"
            . "ATTLOGStamp={$this->AttLogStamp}\r\n"
            . "OPERLOGStamp={$this->OperLogStamp}\r\n"
            . "ATTPHOTOStamp={$this->AttPhotoStamp}\r\n"
            . "ErrorDelay={$this->ErrorDelay}\r\n"
            . "Delay={$this->Delay}\r\n"
            . "TransTimes={$this->TransTimes}\r\n"
            . "TransInterval={$this->TransInterval}\r\n"
            . "TransFlag={$this->TransFlag}\r\n"
            . "TimeZone={$this->TimeZone}\r\n"
            . "Realtime={$this->Realtime}\r\n"
            . "Encrypt={$this->Encrypt}\r\n"
            . "ServerVer=2.2.14\r\n";

        // Tambah UserInfoStamp hanya saat diminta (untuk trigger push user data)
        if (! is_null($userInfoStamp)) {
            $response .= "UserInfoStamp={$userInfoStamp}\r\n";
        }

        return $response . 'TableNameStamp';
    }

    public function createDevice(): void
    {
        Device::create([
            'SN'            => $this->SN,
            'State'         => 1,
            'LastActivity'  => now(),
            'LogStamp'      => $this->AttLogStamp,
            'OpLogStamp'    => $this->OperLogStamp,
            'AttPhotoStamp' => $this->AttPhotoStamp,
            'TransTimes'    => $this->TransTimes,
            'TransFlag'     => $this->TransFlag,
            'TransInterval' => $this->TransInterval,
            'TZAdj'         => $this->TimeZone,
            'PushVersion'   => $this->pushVersion,
        ]);
    }

    public function updateDevice(): void
    {
        Device::where('SN', $this->SN)->update([
            'State'        => 1,
            'PushVersion'  => $this->pushVersion,
            'LastActivity' => now(),
        ]);
    }

    // Parse parameter INFO dari query string dan update kolom perangkat
    // Format: Ver 8.0.4.2-20180713,285,522,1495,192.168.1.1,10,-1,0,0,101
    public function updateDeviceInfo(): void
    {
        $device = Device::find($this->SN);
        if (! $device) {
            return;
        }

        $info = explode(',', $this->deviceInfo);

        $device->update([
            'FWVersion'        => $info[0] ?? null,
            'UserCount'        => $info[1] ?? 0,
            'FPCount'          => $info[2] ?? 0,
            'TransactionCount' => $info[3] ?? 0,
            'IPAddress'        => $info[4] ?? null,
            'AlgVer'           => $info[5] ?? null,
            'FPVersion'        => $info[6] ?? null,
            'LastActivity'     => now(),
        ]);
    }
}
