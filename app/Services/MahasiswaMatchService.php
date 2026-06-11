<?php

namespace App\Services;

use App\Models\UserInfo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MahasiswaMatchService
{
    private const MIN_SCORE  = 70; // skor minimal kemiripan nama (0-100)
    private const API_SIZE   = 10; // jumlah kandidat yang diambil dari API per pencarian

    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.mahasiswa_api.url', 'https://studentreport.tazkia.ac.id');
        $this->apiKey  = config('services.mahasiswa_api.key', '');
    }

    /**
     * Cari NIM mahasiswa berdasarkan nama.
     * Return: ['nim' => '...', 'nama' => '...', 'score' => 85] atau null kalau tidak match.
     *
     * Hasil di-cache di user_infos.nim supaya tidak perlu panggil API setiap absen.
     */
    public function findByName(string $name): ?array
    {
        if (! $this->apiKey || ! $name) return null;

        $nameTrimmed = trim($name);

        try {
            $response = Http::timeout(8)
                ->withoutVerifying()
                ->withHeaders(['X-API-Key' => $this->apiKey])
                ->get("{$this->baseUrl}/api/mahasiswa", [
                    'search' => $nameTrimmed,
                    'page'   => 0,
                    'size'   => self::API_SIZE,
                ]);

            if (! $response->successful()) return null;

            $payload  = $response->json();
            $students = ($payload['data']['content'] ?? $payload['content'] ?? []);

            if (empty($students)) return null;

            $bestScore    = 0;
            $bestStudent  = null;

            foreach ($students as $student) {
                $apiName = trim($student['nama'] ?? '');
                if (! $apiName) continue;

                $score = $this->similarity($nameTrimmed, $apiName);
                if ($score > $bestScore) {
                    $bestScore   = $score;
                    $bestStudent = $student;
                }
            }

            if ($bestScore >= self::MIN_SCORE && $bestStudent) {
                return [
                    'nim'   => $bestStudent['nim'],
                    'nama'  => $bestStudent['nama'],
                    'score' => $bestScore,
                ];
            }

            return null;
        } catch (\Exception $e) {
            Log::debug('MahasiswaMatch error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Cari dan cache NIM ke user_infos.
     * Kalau user sudah punya nim di DB, langsung return tanpa call API.
     */
    public function resolveNimForUser(UserInfo $user): ?array
    {
        // Sudah punya cache NIM
        if ($user->nim) {
            return ['nim' => $user->nim, 'nama' => $user->name, 'score' => 100];
        }

        if (! $user->name) return null;

        $match = $this->findByName($user->name);

        if ($match) {
            // Cache ke DB supaya absen berikutnya tidak perlu API lagi
            $user->update(['nim' => $match['nim']]);
            Log::info("MahasiswaMatch: {$user->badgenumber} '{$user->name}' → NIM {$match['nim']} (score {$match['score']})");
        }

        return $match;
    }

    // Hitung skor kemiripan dua string, 0-100
    private function similarity(string $a, string $b): int
    {
        $a = mb_strtolower(trim($a));
        $b = mb_strtolower(trim($b));

        if ($a === $b) return 100;

        similar_text($a, $b, $percent);
        return (int) round($percent);
    }
}
