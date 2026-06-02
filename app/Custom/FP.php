<?php

namespace App\Custom;

class FP
{
    public string $PIN;
    public string $FID;
    public string $Size;
    public string $Valid;
    public string $TMP;
    public string $SN;

    public function __construct(array $data)
    {
        $this->PIN   = $data['PIN']   ?? '';
        $this->FID   = $data['FID']   ?? '0';
        $this->Size  = $data['Size']  ?? '0';
        $this->Valid = $data['Valid'] ?? '1';
        $this->TMP   = $data['TMP']   ?? '';
        $this->SN    = $data['SN']    ?? '';
    }
}
