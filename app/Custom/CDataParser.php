<?php

namespace App\Custom;

class CDataParser
{
    private string $data;

    public function __construct(string $data)
    {
        $this->data = $data;
    }

    public function parseAttlog(): array
    {
        $lines = preg_split('/\r\n|\r|,|\n/', $this->data);
        $parsedData = [];

        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $fields = explode("\t", $line);

            // Skip jika baris tidak punya cukup field
            if (count($fields) < 3) {
                continue;
            }

            $parsedData[] = [
                'employee_id' => $fields[0],
                'checktime'   => $this->parseChecktime($fields[1]),
                'checktype'   => (int) ($fields[2] ?? 0),
                'verifycode'  => $fields[3] ?? null,
                'WorkCode'    => $fields[4] ?? null,
                'Reserved'    => $fields[5] ?? null,
            ];
        }

        return $parsedData;
    }

    /**
     * Konversi format datetime mesin ZKTeco ke format MySQL.
     * Mesin mengirim: YYYYMMDDHHmmss (14 karakter tanpa separator)
     * Output: YYYY-MM-DD HH:mm:ss
     */
    private function parseChecktime(string $raw): string
    {
        $raw = trim($raw);

        // Sudah dalam format YYYY-MM-DD HH:mm:ss
        if (strlen($raw) === 19 && str_contains($raw, '-')) {
            return $raw;
        }

        // Format ZKTeco: YYYYMMDDHHmmss (14 digit)
        if (strlen($raw) === 14 && ctype_digit($raw)) {
            return substr($raw, 0, 4) . '-'
                . substr($raw, 4, 2) . '-'
                . substr($raw, 6, 2) . ' '
                . substr($raw, 8, 2) . ':'
                . substr($raw, 10, 2) . ':'
                . substr($raw, 12, 2);
        }

        // Fallback: coba parse dengan Carbon
        return \Carbon\Carbon::parse($raw)->format('Y-m-d H:i:s');
    }
}
