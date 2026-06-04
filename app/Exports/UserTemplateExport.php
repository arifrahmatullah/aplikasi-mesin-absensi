<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class UserTemplateExport implements
    FromArray,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithTitle
{
    public function title(): string
    {
        return 'Data Pegawai';
    }

    public function headings(): array
    {
        return ['ID Pegawai', 'Nama', 'No Kartu', 'Password'];
    }

    public function array(): array
    {
        // Contoh data
        return [
            ['1', 'Ahmad Fauzi', '', ''],
            ['2', 'Siti Rahayu', '9876543210', ''],
            ['3', 'Budi Santoso', '', '1234'],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 30,
            'C' => 20,
            'D' => 15,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Header row — background gold, teks putih, bold
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFC8A96E'],
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // Baris contoh — warna terang
            '2:4' => [
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFDF8F0'],
                ],
            ],
        ];
    }
}
