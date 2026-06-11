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
use App\Models\PrayerAttendance;
use App\Models\TemplateFinger;
use App\Models\UserInfo;
use App\Services\MahasiswaMatchService;
use App\Services\PrayerTimeService;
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

        Log::info("ICLOCK RECEIVE [$table] SN=$sn len=" . strlen($rawData), ['raw' => substr($rawData, 0, 500)]);

        // Simpan full body ke file untuk debug
        $debugFile = storage_path("logs/iclock_{$table}_{$sn}_" . date('Ymd_His') . '.txt');
        file_put_contents($debugFile, $rawData);

        if ($table === 'OPERLOG') {
            return $this->handleOperLog($rawData, $sn);
        }

        if ($table === 'ATTLOG') {
            return $this->handleAttLog($rawData, $sn, $request->input('Stamp', 0));
        }

        if ($table === 'USERINFO') {
            $stamp = $request->input('Stamp', null);
            return $this->handleUserInfo($rawData, $sn, $stamp);
        }

        // Log tabel tidak dikenal supaya bisa kita pelajari
        Log::warning("ICLOCK UNKNOWN TABLE [$table] SN=$sn", ['raw' => substr($rawData, 0, 500)]);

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

        Log::info("ICLOCK DEVICECMD RAW SN=$sn", ['body' => substr($rawBody, 0, 1000)]);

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
        $result    = $parsedData['Result'] ?? '';

        Log::info("ICLOCK DEVICECMD SN=$sn ID=$cmdOrder CMD=$cmdName Return=$cmdError", [
            'result_preview' => substr($result, 0, 200),
        ]);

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

            // Setelah CHECK berhasil — reset stamp ke 0 agar mesin push semua data dari awal
            if ($cmdName === 'CHECK' && $cmdError === '0') {
                Device::where('SN', $sn)->update([
                    'LogStamp'      => 0,
                    'OpLogStamp'    => 0,
                    'AttPhotoStamp' => 0,
                ]);
            }

            // Setelah INFO — update detail perangkat dari data Result
            if ($cmdName === 'INFO') {
                $this->updateDeviceFromInfo($sn, $parsedData);
            }

            // Setelah DATA QUERY USERINFO — parse dan simpan user dari Result
            if (str_starts_with($cmdName, 'DATA QUERY USERINFO') && $cmdError === '0' && $result) {
                $this->handleQueryUserResult($sn, urldecode($result));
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

            // Auto-register user jika belum ada di user_infos
            $pin = $record['employee_id'] ?? null;
            if ($pin) {
                $existingUser = UserInfo::where('badgenumber', $pin)->first();
                if (! $existingUser) {
                    UserInfo::create([
                        'badgenumber' => $pin,
                        'name'        => '',
                        'SN'          => $sn,
                    ]);
                }
            }

            // Cek apakah tap masuk window waktu sholat
            try {
                $checkTime = \Carbon\Carbon::parse($record['checktime']);
                $prayer    = app(PrayerTimeService::class)->detectPrayer($checkTime);

                if ($prayer && $pin) {
                    // Cari NIM mahasiswa berdasarkan nama pengguna mesin
                    $nim            = null;
                    $namaMahasiswa  = null;
                    $matchScore     = null;

                    $user = UserInfo::where('badgenumber', $pin)->first();
                    if ($user) {
                        $match = app(MahasiswaMatchService::class)->resolveNimForUser($user);
                        if ($match) {
                            $nim           = $match['nim'];
                            $namaMahasiswa = $match['nama'];
                            $matchScore    = $match['score'];
                        }
                    }

                    PrayerAttendance::firstOrCreate(
                        [
                            'employee_id' => $pin,
                            'prayer_name' => $prayer,
                            'date'        => $checkTime->toDateString(),
                        ],
                        [
                            'nim'            => $nim,
                            'nama_mahasiswa' => $namaMahasiswa,
                            'match_score'    => $matchScore,
                            'check_time'     => $checkTime,
                            'sn'             => $sn,
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::debug("Prayer detect error: " . $e->getMessage());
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

    private function handleUserInfo(string $rawData, string $sn, mixed $stamp = null): \Illuminate\Http\Response
    {
        Log::info("ICLOCK USERINFO SN=$sn stamp=$stamp", ['raw' => substr($rawData, 0, 500)]);

        $count = 0;
        foreach (explode("\n", $rawData) as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $fields = [];
            foreach (explode("\t", $line) as $pair) {
                if (str_contains($pair, '=')) {
                    [$k, $v] = explode('=', $pair, 2);
                    $fields[trim($k)] = trim($v);
                }
            }

            if (empty($fields['PIN'])) continue;

            try {
                UserInfo::updateOrCreate(
                    ['badgenumber' => $fields['PIN'], 'SN' => $sn],
                    [
                        'name'      => $fields['Name']   ?? '',
                        'Privilege' => (int) ($fields['Pri'] ?? 0),
                        'Password'  => $fields['Passwd'] ?? '',
                        'Card'      => $fields['Card']   ?? '',
                    ]
                );
                $count++;
            } catch (\Exception $e) {
                Log::error("USERINFO error: {$e->getMessage()}");
            }
        }

        Log::info("ICLOCK USERINFO SN=$sn saved=$count");

        // Reset UserInfoStamp ke null setelah terima data (tidak push ulang)
        Device::where('SN', $sn)->update(['UserInfoStamp' => null]);

        return response("OK:$count", 200);
    }

    private function handleQueryUserResult(string $sn, string $raw): void
    {
        $count = 0;
        Log::info("ICLOCK QUERY USER SN=$sn raw=" . substr($raw, 0, 300));

        foreach (explode("\n", $raw) as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Parse key=value tab-separated: PIN=1\tName=Ali\tPri=0\t...
            $fields = [];
            foreach (explode("\t", $line) as $pair) {
                if (str_contains($pair, '=')) {
                    [$k, $v] = explode('=', $pair, 2);
                    $fields[trim($k)] = trim($v);
                }
            }

            if (empty($fields['PIN'])) continue;

            try {
                UserInfo::updateOrCreate(
                    ['badgenumber' => $fields['PIN'], 'SN' => $sn],
                    [
                        'name'      => $fields['Name']   ?? '',
                        'Privilege' => (int) ($fields['Pri'] ?? 0),
                        'Password'  => $fields['Passwd'] ?? '',
                        'Card'      => $fields['Card']   ?? '',
                        'AccGroup'  => $fields['Grp']    ?? '',
                        'TimeZones' => $fields['TZ']     ?? '',
                    ]
                );
                $count++;
            } catch (\Exception $e) {
                Log::error("QUERY USER parse error: {$e->getMessage()} | line=$line");
            }
        }

        Log::info("ICLOCK QUERY USER SN=$sn saved=$count");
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
