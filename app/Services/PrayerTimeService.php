<?php

namespace App\Services;

use App\Models\PrayerSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PrayerTimeService
{
    // Kab. Bogor — id dari api.myquran.com/v2/sholat/kota/cari/bogor
    private const CITY_ID = '1204';

    private function beforeMinutes(): int
    {
        return (int) \App\Models\Setting::get('prayer_before_minutes', 10);
    }

    private function afterMinutes(): int
    {
        return (int) \App\Models\Setting::get('prayer_after_minutes', 15);
    }

    /**
     * Ambil jadwal sholat untuk tanggal tertentu.
     * Cek DB dulu, kalau belum ada fetch dari API lalu cache.
     */
    public function getSchedule(string $date): ?PrayerSchedule
    {
        $schedule = PrayerSchedule::find($date);

        if (! $schedule) {
            $schedule = $this->fetchAndCache($date);
        }

        return $schedule;
    }

    /**
     * Cek apakah waktu masuk dalam window sholat mana pun.
     * Return: nama sholat (subuh/dzuhur/ashar/maghrib/isya) atau null.
     */
    public function detectPrayer(Carbon $checkTime): ?string
    {
        $date     = $checkTime->toDateString();
        $schedule = $this->getSchedule($date);

        if (! $schedule) return null;

        foreach (PrayerSchedule::$names as $prayer) {
            $prayerTime = Carbon::createFromFormat(
                'Y-m-d H:i',
                $date . ' ' . $schedule->$prayer
            );

            $windowStart = $prayerTime->copy()->subMinutes($this->beforeMinutes());
            $windowEnd   = $prayerTime->copy()->addMinutes($this->afterMinutes());

            if ($checkTime->between($windowStart, $windowEnd)) {
                return $prayer;
            }
        }

        return null;
    }

    /**
     * Jadwal sholat untuk tanggal tertentu beserta info window-nya.
     */
    public function getTodayWindows(?string $date = null): array
    {
        $today    = $date ?? today()->toDateString();
        $schedule = $this->getSchedule($today);

        if (! $schedule) return [];

        $result = [];
        foreach (PrayerSchedule::$names as $prayer) {
            $prayerTime = Carbon::createFromFormat('Y-m-d H:i', $today . ' ' . $schedule->$prayer);
            $result[$prayer] = [
                'label'        => PrayerSchedule::$labels[$prayer],
                'time'         => $schedule->$prayer,
                'window_start' => $prayerTime->copy()->subMinutes($this->beforeMinutes())->format('H:i'),
                'window_end'   => $prayerTime->copy()->addMinutes($this->afterMinutes())->format('H:i'),
                'is_active'    => now()->between(
                    $prayerTime->copy()->subMinutes($this->beforeMinutes()),
                    $prayerTime->copy()->addMinutes($this->afterMinutes())
                ),
            ];
        }

        return $result;
    }

    // ── Private ──────────────────────────────────────────────────────────────

    private function fetchAndCache(string $date): ?PrayerSchedule
    {
        try {
            [$year, $month, $day] = explode('-', $date);

            $response = Http::timeout(8)
                ->withoutVerifying()
                ->get("https://api.myquran.com/v2/sholat/jadwal/" . self::CITY_ID . "/{$year}/{$month}/{$day}");

            if (! $response->successful()) {
                Log::warning("PrayerTimeService: API gagal untuk $date");
                return null;
            }

            $jadwal = $response->json('data.jadwal');

            if (empty($jadwal)) return null;

            return PrayerSchedule::create([
                'date'    => $date,
                'subuh'   => $jadwal['subuh'],
                'dzuhur'  => $jadwal['dzuhur'],
                'ashar'   => $jadwal['ashar'],
                'maghrib' => $jadwal['maghrib'],
                'isya'    => $jadwal['isya'],
            ]);
        } catch (\Exception $e) {
            Log::error("PrayerTimeService error: " . $e->getMessage());
            return null;
        }
    }
}
