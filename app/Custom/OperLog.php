<?php

namespace App\Custom;

class OperLog
{
    private string $rawData;

    public function __construct(string $rawData)
    {
        $this->rawData = $rawData;
    }

    public function parser(): array
    {
        $items = explode("\n", $this->rawData);
        $data = [];

        foreach ($items as $item) {
            $item = trim($item);
            if ($item === '') {
                continue;
            }

            $breakIndex = strpos($item, ' ');
            if ($breakIndex === false) {
                continue;
            }

            $opType  = substr($item, 0, $breakIndex);
            $content = substr($item, $breakIndex + 1);

            if ($opType === '') {
                continue;
            }

            $itemData = match ($opType) {
                'OPLOG'        => $this->parseOplogData($content),
                'USER', 'FP'   => $this->parseUserData($content),
                default        => [],
            };

            $data[] = [
                'opType' => $opType,
                'data'   => $itemData,
            ];
        }

        return $data;
    }

    public function parseOplogData(string $content): array
    {
        $keyValuePairs = explode("\t", $content);

        return [
            'OpType'   => $keyValuePairs[0] ?? null,
            'OpWho'    => $keyValuePairs[1] ?? null,
            'OpTime'   => $keyValuePairs[2] ?? null,
            'Value1'   => $keyValuePairs[3] ?? null,
            'Value2'   => $keyValuePairs[4] ?? null,
            'Value3'   => $keyValuePairs[5] ?? null,
            'Reserved' => $keyValuePairs[6] ?? null,
        ];
    }

    public function parseUserData(string $content): array
    {
        $keyValuePairs = explode("\t", $content);
        $entryData = [];

        foreach ($keyValuePairs as $pair) {
            if (! str_contains($pair, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $pair, 2);
            $entryData[trim($key)] = trim($value);
        }

        return $entryData;
    }

    public function getDescriptions(int $opType): string
    {
        $desc = [
            0  => 'Startup',
            1  => 'Shutdown',
            2  => 'Authentication fails',
            3  => 'Alarm',
            4  => 'Access menu',
            5  => 'Change settings',
            6  => 'Enroll fingerprint',
            7  => 'Enroll password',
            8  => 'Enroll HID card',
            9  => 'Delete user',
            10 => 'Delete fingerprint',
            11 => 'Delete password',
            12 => 'Delete RF card',
            13 => 'Clear data',
            14 => 'Create MF card',
            15 => 'Enroll MF card',
            16 => 'Register MF card',
            17 => 'Delete MF card registration',
            18 => 'Clear MF card content',
            19 => 'Move enrolled data into the card',
            20 => 'Copy data in the card to the machine',
            21 => 'Set time',
            22 => 'Delivery configuration',
            23 => 'Delete entry and exit records',
            24 => 'Clear administrator privilege',
        ];

        return $desc[$opType] ?? 'Unknown operation';
    }
}
