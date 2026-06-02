<?php

namespace App\Http\Controllers;

use App\Custom\CDataParser;
use App\Custom\DeviceOptions;
use App\Custom\FP;
use App\Custom\OperLog;
use App\Custom\UserInfo as CustomUserInfo;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\DeviceCmd;
use App\Models\TemplateFinger;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IclockController extends Controller
{
    /**
     * GET /iclock/cdata — Initial handshake dari mesin.
     * Mesin mengirim SN + INFO, server balas dengan konfigurasi.
     */
    public function handshake(Request $request)
    {
        $sn           = $request->input('SN');
        $deviceOption = new DeviceOptions($request);

        Log::info("ICLOCK HANDSHAKE: $sn");

        $device = Device::find($sn);
        if ($device) {
            $deviceOption->updateDevice();
        } else {
            $deviceOption->createDevice();
        }

        return response($deviceOption->getOptions(), 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * POST /iclock/cdata — Menerima data push dari mesin.
     * Tipe data ditentukan oleh query param `table`: ATTLOG atau OPERLOG.
     */
    public function receiveRecords(Request $request)
    {
        $table   = $request->input('table');
        $sn      = $request->input('SN');
        $rawData = $request->getContent();

        Log::info("ICLOCK RECEIVE [$table] SN=$sn", ['raw' => substr($rawData, 0, 300)]);

        if ($table === 'OPERLOG') {
            return $this->handleOperLog($rawData, $sn);
        }

        if ($table === 'ATTLOG') {
            return $this->handleAttLog($rawData, $sn, $request->input('Stamp', 0));
        }

        return response('OK', 200);
    }

    /**
     * GET /iclock/getrequest — Mesin polling command yang antri.
     * Dipanggil mesin setiap Delay detik (default 10 detik).
     */
    public function getrequest(Request $request)
    {
        $sn   = $request->input('SN');
        $info = $request->input('INFO');

        if (! $sn) {
            return response('OK', 200);
        }

        // Update info perangkat jika ada parameter INFO
        if ($info) {
            (new DeviceOptions($request))->updateDeviceInfo();
        }

        Device::where('SN', $sn)->update(['LastActivity' => now(), 'State' => 1]);

        $deviceCmd = DeviceCmd::pending($sn);
        if ($deviceCmd) {
            Log::info("ICLOCK GETREQUEST SN=$sn CMD={$deviceCmd->CmdContent}");
            $deviceCmd->update(['CmdTransTime' => now()]);

            return response("C:{$deviceCmd->CmdOrder}:{$deviceCmd->CmdContent}", 200)
                ->header('Content-Type', 'text/plain');
        }

        return response('OK', 200);
    }

    /**
     * POST /iclock/devicecmd — Mesin melaporkan hasil eksekusi command.
     * Body format: ID=<order>&Error=<code>&CMD=<name>&Result=<data>
     */
    public function devicecmd(Request $request)
    {
        $sn      = $request->input('SN');
        $rawBody = $request->getContent();

        // Parse key=value pairs dari body
        $parsedData = [];
        foreach (explode('&', $rawBody) as $segment) {
            if (str_contains($segment, '=')) {
                [$key, $value] = explode('=', $segment, 2);
                $parsedData[trim($key)] = trim($value);
            }
        }

        // Beberapa mesin mengirim body baris per baris, bukan &-separated
        if (empty($parsedData)) {
            foreach (explode("\n", $rawBody) as $line) {
                if (str_contains($line, '=')) {
                    [$key, $value] = explode('=', $line, 2);
                    $parsedData[trim($key)] = trim($value);
                }
            }
        }

        $cmdOrder  = $parsedData['ID']     ?? null;
        $cmdError  = $parsedData['Return'] ?? $parsedData['Error'] ?? '0';
        $cmdName   = $parsedData['CMD']    ?? '';

        Log::info("ICLOCK DEVICECMD SN=$sn ID=$cmdOrder CMD=$cmdName Return=$cmdError");

        if (! $cmdOrder) {
            return response('OK', 200);
        }

        $deviceCmd = DeviceCmd::where('SN', $sn)
            ->where('CmdOrder', $cmdOrder)
            ->first();

        if ($deviceCmd) {
            $deviceCmd->update([
                'CmdOverTime' => now(),
                'CmdReturn'   => (int) $cmdError,
            ]);

            // Setelah CHECK berhasil — set stamp ke 9999 agar mesin kirim data saat poll berikutnya
            if ($cmdName === 'CHECK' && $cmdError === '0') {
                Device::where('SN', $sn)->update([
                    'LogStamp'      => 9999,
                    'OpLogStamp'    => 9999,
                    'AttPhotoStamp' => 9999,
                ]);
            }

            // Setelah INFO — update detail perangkat dari data Result
            if ($cmdName === 'INFO') {
                $this->updateDeviceFromInfo($sn, $parsedData);
            }
        }

        return response('OK', 200);
    }

    // ── Private helpers ──────────────────────────────────────────────────

    private function handleAttLog(string $rawData, string $sn, mixed $stamp): \Illuminate\Http\Response
    {
        $records = (new CDataParser($rawData))->parseAttlog();
        $count   = 0;

        foreach ($records as $record) {
            try {
                Attendance::create(array_merge($record, [
                    'sn'    => $sn,
                    'stamp' => (int) $stamp,
                ]));
                $count++;
            } catch (\Exception $e) {
                // Unique constraint violation (duplikat) atau error lain — skip
                Log::debug("ATTLOG skip: {$e->getMessage()}");
            }
        }

        Log::info("ICLOCK ATTLOG SN=$sn saved=$count total=" . count($records));

        return response("OK:$count", 200);
    }

    private function handleOperLog(string $rawData, string $sn): \Illuminate\Http\Response
    {
        $items = (new OperLog($rawData))->parser();
        $count = 0;

        foreach ($items as $item) {
            $item['data']['SN'] = $sn;

            try {
                switch ($item['opType']) {
                    case 'USER':
                        UserInfo::saveUser(new CustomUserInfo($item['data']));
                        $count++;
                        break;

                    case 'FP':
                        TemplateFinger::saveFinger(new FP($item['data']));
                        $count++;
                        break;

                    case 'OPLOG':
                        // Log operasi mesin — bisa disimpan ke devlogs jika diperlukan
                        break;
                }
            } catch (\Exception $e) {
                Log::error("OPERLOG error [{$item['opType']}]: {$e->getMessage()}");
            }
        }

        Log::info("ICLOCK OPERLOG SN=$sn processed=$count");

        return response("OK:$count\nPOST from: $sn", 200);
    }

    private function updateDeviceFromInfo(string $sn, array $data): void
    {
        $fields = [
            'SN'               => $data['~SerialNumber']    ?? null,
            'DeviceName'       => $data['~DeviceName']      ?? null,
            'TransactionCount' => $data['TransactionCount'] ?? null,
            'UserCount'        => $data['UserCount']        ?? null,
            'MainTime'         => $data['MainTime']         ?? null,
            'MaxFingerCount'   => $data['~MaxFingerCount']  ?? null,
            'MaxAttLogCount'   => $data['~MaxAttLogCount']  ?? null,
            'FPCount'          => $data['FPCount']          ?? null,
            'FWVersion'        => $data['FWVersion']        ?? null,
            'PushVersion'      => $data['PushVersion']      ?? null,
            'AlgVer'           => $data['~AlgVer']          ?? null,
            'FlashSize'        => $data['FlashSize']        ?? null,
            'FreeFlashSize'    => $data['FreeFlashSize']    ?? null,
            'Language'         => $data['Language']         ?? null,
            'VOLUME'           => $data['VOLUME']           ?? null,
            'DtFmt'            => $data['DtFmt']            ?? null,
            'IPAddress'        => $data['IPAddress']        ?? null,
            'IsTFT'            => $data['IsTFT']            ?? null,
            'Platform'         => $data['~Platform']        ?? null,
            'Brightness'       => $data['Brightness']       ?? null,
            'BackupDev'        => $data['BackupDev']        ?? null,
            'OEMVendor'        => $data['~OEMVendor']       ?? null,
            'FPVersion'        => $data['FPVersion']        ?? null,
        ];

        // Hapus nilai null agar tidak menimpa data yang sudah ada
        $fields = array_filter($fields, fn ($v) => ! is_null($v));

        Log::info("ICLOCK INFO update SN=$sn", $fields);

        DB::table('devices')->updateOrInsert(['SN' => $sn], $fields);
    }
}
