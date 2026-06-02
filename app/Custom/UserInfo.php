<?php

namespace App\Custom;

class UserInfo
{
    public string $PIN;
    public string $Name;
    public string $Pri;
    public string $Passwd;
    public string $Card;
    public string $Grp;
    public string $TZ;
    public string $Verify;
    public string $ViceCard;
    public string $SN;

    public function __construct(array $data)
    {
        $this->PIN      = $data['PIN']      ?? '';
        $this->Name     = $data['Name']     ?? '';
        $this->Pri      = $data['Pri']      ?? '0';
        $this->Passwd   = $data['Passwd']   ?? '';
        $this->Card     = $data['Card']     ?? '';
        $this->Grp      = $data['Grp']      ?? '1';
        $this->TZ       = $data['TZ']       ?? '';
        $this->Verify   = $data['Verify']   ?? '0';
        $this->ViceCard = $data['ViceCard'] ?? '';
        $this->SN       = $data['SN']       ?? '';
    }
}
