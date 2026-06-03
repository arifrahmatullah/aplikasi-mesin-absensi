<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\UserInfo;

class DashboardController extends Controller
{
    public function index()
    {
        $devices   = Device::orderByDesc('LastActivity')->get();
        $onlineIds = $devices->filter(fn ($d) => $d->isOnline())->pluck('SN');

        $stats = [
            'devices_total'  => $devices->count(),
            'devices_online' => $onlineIds->count(),
            'today_count'    => Attendance::whereDate('checktime', today())->count(),
            'user_count'     => UserInfo::count(),
            'total_att'      => Attendance::count(),
        ];

        $recentAttendances = Attendance::orderByDesc('checktime')->limit(8)->get();

        return view('dashboard', compact('stats', 'devices', 'recentAttendances'));
    }
}
