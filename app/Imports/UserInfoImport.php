<?php

namespace App\Imports;

use App\Models\UserInfo;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class UserInfoImport implements
    ToModel,
    WithHeadingRow,
    SkipsOnError,
    WithChunkReading
{
    use SkipsErrors;

    public int $imported = 0;
    public int $updated  = 0;
    public int $skipped  = 0;

    private array $headerMap = [
        'id_pegawai'   => 'badgenumber',
        'pin'          => 'badgenumber',
        'badgenumber'  => 'badgenumber',
        'no'           => 'badgenumber',
        'nip'          => 'badgenumber',
        'nim'          => 'badgenumber',
        'nama'         => 'name',
        'name'         => 'name',
        'nama_lengkap' => 'name',
        'full_name'    => 'name',
        'password'     => 'Password',
        'card'         => 'Card',
        'no_kartu'     => 'Card',
        'privilege'    => 'Privilege',
        'hak_akses'    => 'Privilege',
    ];

    public function model(array $row): ?UserInfo
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $k = strtolower(str_replace([' ', '-'], '_', trim((string) $key)));
            $normalized[$k] = $value;
        }

        $mapped = [];
        foreach ($this->headerMap as $alias => $field) {
            if (isset($normalized[$alias]) && $normalized[$alias] !== null && $normalized[$alias] !== '') {
                $mapped[$field] = trim((string) $normalized[$alias]);
            }
        }

        $pin = $mapped['badgenumber'] ?? null;
        if (! $pin) {
            $this->skipped++;
            return null;
        }

        $existing = UserInfo::where('badgenumber', (string) $pin)->first();

        if ($existing) {
            // Update — timpa dengan data dari file
            $existing->update([
                'name'      => $mapped['name']      ?? $existing->name,
                'Password'  => $mapped['Password']  ?? $existing->Password,
                'Card'      => $mapped['Card']       ?? $existing->Card,
                'Privilege' => (int) ($mapped['Privilege'] ?? $existing->Privilege),
            ]);
            $this->updated++;
            return null; // null = tidak buat record baru
        }

        $this->imported++;

        return new UserInfo([
            'badgenumber' => (string) $pin,
            'name'        => $mapped['name']      ?? '',
            'Password'    => $mapped['Password']  ?? '',
            'Card'        => $mapped['Card']       ?? '',
            'Privilege'   => (int) ($mapped['Privilege'] ?? 0),
        ]);
    }

    public function chunkSize(): int { return 200; }
}
