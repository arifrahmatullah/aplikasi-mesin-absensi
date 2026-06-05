<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::query()
            ->with('userInfo:badgenumber,name')
            ->orderByDesc('checktime');

        if ($request->filled('sn')) {
            $query->where('sn', $request->input('sn'));
        }
        if ($request->filled('date')) {
            $query->whereDate('checktime', $request->input('date'));
        }
        if ($request->filled('checktype') && $request->input('checktype') !== '') {
            $query->where('checktype', $request->input('checktype'));
        }
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('employee_id', 'like', "%$q%")
                    ->orWhereHas('userInfo', fn ($u) => $u->where('name', 'like', "%$q%"));
            });
        }

        $attendances = $query->paginate(50)->withQueryString();
        $devices     = Device::orderBy('SN')->get(['SN', 'DeviceName']);

        return view('attendance.index', compact('attendances', 'devices'));
    }
}
