<?php

namespace App\Console\Commands;

use App\Models\UserInfo;
use App\Services\MahasiswaMatchService;
use Illuminate\Console\Command;

class MatchMahasiswaNim extends Command
{
    protected $signature   = 'mahasiswa:match-nim {--force : Proses ulang user yang sudah punya NIM}';
    protected $description = 'Cocokkan nama pengguna mesin dengan NIM mahasiswa dari API';

    public function handle(MahasiswaMatchService $service): int
    {
        $query = UserInfo::whereNotNull('name')->where('name', '!=', '');
        if (! $this->option('force')) {
            $query->whereNull('nim');
        }

        $users = $query->get();
        $this->info("Memproses {$users->count()} pengguna...");

        $matched   = 0;
        $unmatched = 0;

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        foreach ($users as $user) {
            $match = $service->resolveNimForUser($user);
            if ($match) {
                $matched++;
                $this->line(" <info>✓</info> [{$user->badgenumber}] {$user->name} → {$match['nim']} (skor {$match['score']})");
            } else {
                $unmatched++;
            }
            $bar->advance();
            usleep(200_000); // 0.2 detik jeda supaya tidak spam API
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Selesai. Berhasil: {$matched}, Tidak cocok: {$unmatched}");

        return self::SUCCESS;
    }
}
