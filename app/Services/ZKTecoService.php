<?php

namespace App\Services;

/**
 * ZKTeco UDP SDK Service — port 4370
 * Protokol biner ZKTeco via UDP berdasarkan pyzk open-source library.
 */
class ZKTecoService
{
    private string $ip;
    private int    $port;
    private int    $timeout;
    private mixed  $socket   = null;
    public  int    $sessionId = 0;
    private int    $replyId   = 0;

    // Commands
    private const CMD_CONNECT       = 1000;
    private const CMD_EXIT          = 1001;
    private const CMD_ENABLEDEVICE  = 1002;
    private const CMD_DISABLEDEVICE = 1003;
    private const CMD_ACK_OK        = 2000;
    private const CMD_PREPARE_DATA  = 1500;
    private const CMD_DATA          = 1501;
    private const CMD_FREE_DATA     = 1502;
    private const CMD_DATA_WRRQ     = 0x0065;

    public function __construct(string $ip, int $port = 4370, int $timeout = 8)
    {
        $this->ip      = $ip;
        $this->port    = $port;
        $this->timeout = $timeout;
    }

    // ── Public API ──────────────────────────────────────────────────────────

    public function connect(): bool
    {
        $this->socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if (! $this->socket) return false;

        socket_set_option($this->socket, SOL_SOCKET, SO_RCVTIMEO, [
            'sec' => $this->timeout, 'usec' => 0,
        ]);

        $this->sessionId = 0;
        $this->replyId   = 0xffff;

        $reply = $this->sendCommand(self::CMD_CONNECT);
        if ($reply === false || strlen($reply) < 8) return false;

        $cmd = unpack('v', substr($reply, 0, 2))[1];

        // Terima ACK_OK (2000) atau response lain yang valid (non-error)
        // Beberapa firmware pakai kode berbeda tapi tetap kirim session_id
        if ($cmd === 0xFFFF || $cmd === 0xFFFE) return false;

        // Extract session_id dari byte 4-5
        $this->sessionId = unpack('v', substr($reply, 4, 2))[1];

        return $this->sessionId > 0;
    }

    public function disconnect(): void
    {
        if ($this->socket) {
            $this->sendCommand(self::CMD_EXIT);
            socket_close($this->socket);
            $this->socket = null;
        }
    }

    public function disableDevice(): bool
    {
        $reply = $this->sendCommand(self::CMD_DISABLEDEVICE, pack('v', 0));
        return $reply !== false;
    }

    public function enableDevice(): bool
    {
        $reply = $this->sendCommand(self::CMD_ENABLEDEVICE);
        return $reply !== false;
    }

    /**
     * Ambil semua user dari mesin.
     * Return: array of ['pin'=>'1', 'name'=>'Ahmad', 'privilege'=>0, 'password'=>'', 'card'=>'']
     */
    public function getUsers(): array
    {
        $data  = pack('v', 5); // type 5 = users
        $reply = $this->sendCommand(self::CMD_DATA_WRRQ, $data);

        if ($reply === false) return [];

        $cmd = unpack('v', substr($reply, 0, 2))[1];

        if ($cmd === self::CMD_DATA) {
            return $this->parseUsers(substr($reply, 8));
        }

        if ($cmd === self::CMD_PREPARE_DATA) {
            $size = unpack('V', substr($reply, 8, 4))[1];
            return $this->readBulkData($size);
        }

        return [];
    }

    // ── Private helpers ─────────────────────────────────────────────────────

    private function sendCommand(int $cmd, string $data = ''): string|false
    {
        if (! $this->socket) return false;

        $this->replyId = ($this->replyId + 1) & 0xFFFF;

        $buf      = pack('vvvv', $cmd, 0, $this->sessionId, $this->replyId) . $data;
        $checksum = $this->checksum($buf);
        $buf      = pack('vvvv', $cmd, $checksum, $this->sessionId, $this->replyId) . $data;

        $r = @socket_sendto($this->socket, $buf, strlen($buf), 0, $this->ip, $this->port);
        if ($r === false) return false;

        $resp = ''; $from = ''; $port = 0;
        $r = @socket_recvfrom($this->socket, $resp, 4096, 0, $from, $port);

        return ($r !== false && strlen($resp) > 0) ? $resp : false;
    }

    private function readBulkData(int $totalSize): array
    {
        $raw = '';

        while (strlen($raw) < $totalSize) {
            $chunk = ''; $from = ''; $port = 0;
            $r = @socket_recvfrom($this->socket, $chunk, 4096, 0, $from, $port);
            if ($r === false || strlen($chunk) < 8) break;

            $cmd = unpack('v', substr($chunk, 0, 2))[1];
            if ($cmd === self::CMD_DATA) {
                $raw .= substr($chunk, 8);
            }
        }

        $this->sendCommand(self::CMD_FREE_DATA);

        return $this->parseUsers($raw);
    }

    private function parseUsers(string $raw): array
    {
        if (strlen($raw) < 28) return [];

        $users   = [];
        $len     = strlen($raw);

        // Deteksi ukuran record: 28 bytes (lama) atau 73 bytes (baru)
        $recSize = 28;
        if ($len >= 73 && ($len % 73 === 0) && ($len % 28 !== 0)) {
            $recSize = 73;
        } elseif ($len >= 73 * 3 && ($len % 73 === 0)) {
            $recSize = 73;
        }

        for ($offset = 0; $offset + $recSize <= $len; $offset += $recSize) {
            $rec = substr($raw, $offset, $recSize);

            if ($recSize === 28) {
                $uid  = unpack('v', substr($rec, 0, 2))[1];
                $priv = ord($rec[2]);
                $pass = rtrim(substr($rec, 3, 8), "\x00");
                $name = rtrim(substr($rec, 11, 24), "\x00");
                $pin  = (string) $uid;
                $card = '';
            } else {
                $uid  = unpack('v', substr($rec, 0, 2))[1];
                $priv = ord($rec[2]);
                $pass = rtrim(substr($rec, 3, 8), "\x00");
                $name = rtrim(substr($rec, 11, 24), "\x00");
                $cardInt = unpack('V', substr($rec, 35, 4))[1];
                $card = $cardInt > 0 ? (string) $cardInt : '';
                $pin  = rtrim(substr($rec, 48, 9), "\x00");
                if (empty($pin)) $pin = (string) $uid;
            }

            if ($uid > 0) {
                $users[] = [
                    'pin'       => $pin,
                    'name'      => $this->toUtf8($name),
                    'privilege' => $priv,
                    'password'  => $pass,
                    'card'      => $card,
                ];
            }
        }

        return $users;
    }

    private function checksum(string $buf): int
    {
        $sum = 0;
        $len = strlen($buf);
        for ($i = 0; $i < $len - 1; $i += 2) {
            $lo   = ord($buf[$i]);
            $hi   = ord($buf[$i + 1]);
            $sum += ($hi << 8) | $lo;
            if ($sum > 0xFFFF) {
                $sum = ($sum & 0xFFFF) + ($sum >> 16);
            }
        }
        if ($len % 2 === 1) {
            $sum += ord($buf[$len - 1]);
        }
        return (~$sum) & 0xFFFF;
    }

    private function toUtf8(string $str): string
    {
        $str = rtrim($str, "\x00");
        if ($str === '') return '';
        if (! mb_check_encoding($str, 'UTF-8')) {
            return mb_convert_encoding($str, 'UTF-8', 'GB2312') ?: $str;
        }
        return $str;
    }
}
