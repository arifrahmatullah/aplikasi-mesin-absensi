<?php

namespace App\Imports;

use App\Models\UserInfo;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class UserInfoImport implements
    ToModel,
    WithHeadingRow,
    SkipsOnError,
    WithBatchInserts,
    WithChunkReading
{
    use SkipsErrors;

    public int $imported = 0;
    public int $skipped  = 0;

    // Kolom yang dikenali (fleksibel — header bahasa Indonesia atau Inggris)
    private array $headerMap = [
        'id_pegawai'  => 'badgenumber',
        'pin'         => 'badgenumber',
        'badgenumber' => 'badgenumber',
        'no'          => 'badgenumber',
        'nip'         => 'badgenumber',
        'nim'         => 'badgenumber',
        'nama'        => 'name',
        'name'        => 'name',
        'nama_lengkap'=> 'name',
        'full_name'   => 'name',
        'password'    => 'Password',
        'card'        => 'Card',
        'no_kartu'    => 'Card',
        'privilege'   => 'Privilege',
        'hak_akses'   => 'Privilege',
    ];

    public function model(array $row): ?UserInfo
    {
        // Normalisasi header: lowercase + ganti spasi dengan underscore
        $normalized = [];
        foreach ($row as $key => $value) {
            $k = strtolower(str_replace([' ', '-'], '_', trim((string) $key)));
            $normalized[$k] = $value;
        }

        // Map ke field yang dikenal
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

        $this->imported++;

        return new UserInfo([
            'badgenumber' => (string) $pin,
            'name'        => $mapped['name']      ?? '',
            'Password'    => $mapped['Password']  ?? '',
            'Card'        => $mapped['Card']       ?? '',
            'Privilege'   => (int) ($mapped['Privilege'] ?? 0),
        ]);
    }

    public function batchSize(): int  { return 100; }
    public function chunkSize(): int  { return 500; }

    public function uniqueBy(): array
    {
        return ['badgenumber'];
    }
}
