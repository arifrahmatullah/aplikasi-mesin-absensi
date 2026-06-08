<?php

namespace App\Http\Controllers;

use App\Models\PrayerAttendance;
use App\Models\PrayerSchedule;
use App\Models\Setting;
use App\Models\UserInfo;
use App\Services\PrayerTimeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PrayerAttendanceController extends Controller
{
    public function __construct(private PrayerTimeService $prayerService) {}

    public function saveTolerance(Request $request)
    {
        $request->validate([
            'before_minutes' => 'required|integer|min:0|max:60',
            'after_minutes'  => 'required|integer|min:0|max:60',
        ]);

        Setting::set('prayer_before_minutes', $request->before_minutes);
        Setting::set('prayer_after_minutes',  $request->after_minutes);

        return back()->with('success', "Toleransi disimpan: {$request->before_minutes} menit sebelum, {$request->after_minutes} menit sesudah adzan.");
    }

    public function index(Request $request)
    {
        $date  = $request->input('date', today()->toDateString());
        $prayer = $request->input('prayer', '');
        $q     = $request->input('q', '');

        // Jadwal sholat hari yang dipilih
        $schedule = $this->prayerService->getSchedule($date);
        $windows  = $schedule ? $this->prayerService->getTodayWindows($date) : [];

        // Semua mahasiswa yang diketahui
        $users = UserInfo::orderBy('badgenumber')->get(['badgenumber', 'name']);

        // Data absensi sholat hari itu
        $attendancesRaw = PrayerAttendance::where('date', $date)
            ->when($prayer, fn($q) => $q->where('prayer_name', $prayer))
            ->when($q, fn($query) => $query->where(function($sub) use ($q) {
                $sub->where('employee_id', 'like', "%$q%")
                    ->orWhereHas('userInfo', fn($u) => $u->where('name', 'like', "%$q%"));
            }))
            ->with('userInfo:badgenumber,name')
            ->get()
            ->keyBy(fn($a) => $a->employee_id . '_' . $a->prayer_name);

        // Build summary grid: user × prayer
        $summary = [];
        foreach ($users as $user) {
            $row = ['user' => $user, 'prayers' => []];
            foreach (PrayerSchedule::$names as $p) {
                $key = $user->badgenumber . '_' . $p;
                $row['prayers'][$p] = $attendancesRaw->get($key);
            }
            // Hanya tampilkan jika ada filter atau ada absensi
            if ($q || $prayer) {
                $hasData = collect($row['prayers'])->filter()->isNotEmpty();
                if (! $hasData && ($q || $prayer)) {
                    // Filter: hanya tampilkan user yang ada data absensi sholatnya
                    $match = ! $q || str_contains(strtolower($user->name), strtolower($q))
                                  || str_contains($user->badgenumber, $q);
                    if (! $match) continue;
                }
            }
            $summary[] = $row;
        }

        // Statistik per waktu sholat
        $stats = [];
        foreach (PrayerSchedule::$names as $p) {
            $stats[$p] = PrayerAttendance::where('date', $date)
                ->where('prayer_name', $p)->count();
        }

        $beforeMinutes = (int) Setting::get('prayer_before_minutes', 10);
        $afterMinutes  = (int) Setting::get('prayer_after_minutes', 15);

        return view('prayer.index', compact(
            'date', 'prayer', 'q', 'schedule', 'windows', 'summary', 'stats', 'users',
            'beforeMinutes', 'afterMinutes'
        ));
    }
}
