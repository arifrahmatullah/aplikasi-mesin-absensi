<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MahasiswaApiController extends Controller
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.mahasiswa_api.url', 'https://studentreport.tazkia.ac.id');
        $this->apiKey  = config('services.mahasiswa_api.key', '');
    }

    public function index(Request $request)
    {
        $page   = max(1, (int) $request->input('page', 1));
        $size   = (int) $request->input('size', 20);
        $search = $request->input('search', '');

        if (! $this->apiKey) {
            return view('mahasiswa.index', [
                'students'      => [],
                'meta'          => null,
                'search'        => $search,
                'page'          => $page,
                'size'          => $size,
                'error'         => 'API Key belum dikonfigurasi. Tambahkan MAHASISWA_API_KEY di file .env',
                'noKey'         => true,
            ]);
        }

        try {
            $response = Http::timeout(10)
                ->withoutVerifying()
                ->withHeaders(['X-API-Key' => $this->apiKey])
                ->get("{$this->baseUrl}/api/mahasiswa", [
                    'page'   => $page - 1,
                    'size'   => $size,
                    'search' => $search,
                ]);

            if ($response->status() === 401) {
                return view('mahasiswa.index', [
                    'students' => [], 'meta' => null,
                    'search' => $search, 'page' => $page, 'size' => $size,
                    'error' => 'API Key tidak valid atau tidak memiliki akses.',
                    'noKey' => false,
                ]);
            }

            if (! $response->successful()) {
                return view('mahasiswa.index', [
                    'students' => [], 'meta' => null,
                    'search' => $search, 'page' => $page, 'size' => $size,
                    'error' => "API merespons dengan status {$response->status()}. Coba beberapa saat lagi.",
                    'noKey' => false,
                ]);
            }

            $payload = $response->json();
            // Response dibungkus dalam key 'data'
            $data = $payload['data'] ?? $payload;

            return view('mahasiswa.index', [
                'students' => $data['content'] ?? [],
                'meta'     => [
                    'totalElements' => $data['totalElements'] ?? 0,
                    'totalPages'    => $data['totalPages']    ?? 1,
                    'currentPage'   => ($data['currentPage']  ?? 0) + 1,
                    'size'          => $data['size']           ?? $size,
                ],
                'search' => $search,
                'page'   => $page,
                'size'   => $size,
                'error'  => null,
                'noKey'  => false,
            ]);
        } catch (\Exception $e) {
            Log::error('MahasiswaAPI error: ' . $e->getMessage());
            return view('mahasiswa.index', [
                'students' => [], 'meta' => null,
                'search' => $search, 'page' => $page, 'size' => $size,
                'error' => 'Tidak dapat terhubung ke API: ' . $e->getMessage(),
                'noKey' => false,
            ]);
        }
    }

    public function show(string $nim)
    {
        if (! $this->apiKey) {
            abort(503, 'API Key belum dikonfigurasi.');
        }

        try {
            $response = Http::timeout(10)
                ->withoutVerifying()
                ->withHeaders(['X-API-Key' => $this->apiKey])
                ->get("{$this->baseUrl}/api/mahasiswa/{$nim}");

            if ($response->status() === 404) {
                abort(404, 'Data mahasiswa tidak ditemukan.');
            }

            if (! $response->successful()) {
                abort(503, "API merespons dengan status {$response->status()}.");
            }

            $payload = $response->json();
            // Response dibungkus dalam key 'data', yang mungkin berisi sub-key 'content' (list) atau langsung object
            $inner   = $payload['data'] ?? $payload;
            // Kalau masih berupa paginated list (ada 'content'), ambil item pertama
            $student = isset($inner['content']) ? ($inner['content'][0] ?? $inner) : $inner;

            return view('mahasiswa.show', compact('student', 'nim'));
        } catch (\Exception $e) {
            Log::error("MahasiswaAPI detail error NIM=$nim: " . $e->getMessage());
            abort(503, 'Tidak dapat terhubung ke API.');
        }
    }
}
