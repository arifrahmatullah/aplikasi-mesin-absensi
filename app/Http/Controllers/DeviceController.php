<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\DeviceCmd;
use App\Models\Setting;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::orderByDesc('LastActivity')->paginate(20);
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'SN'         => 'required|string|max:20|unique:devices,SN',
            'DeviceName' => 'nullable|string|max:100',
            'IPAddress'  => 'nullable|ip',
        ]);

        Device::create(array_merge($validated, ['State' => 0]));

        return redirect()->route('devices.index')
            ->with('success', 'Perangkat berhasil ditambahkan.');
    }

    public function show(string $sn)
    {
        $device      = Device::findOrFail($sn);
        $cmds        = DeviceCmd::where('SN', $sn)->orderByDesc('CmdOrder')->limit(20)->get();
        $attendances = Attendance::where('sn', $sn)->orderByDesc('checktime')->limit(50)->get();

        return view('devices.show', compact('device', 'cmds', 'attendances'));
    }

    public function update(Request $request, string $sn)
    {
        $device    = Device::findOrFail($sn);
        $validated = $request->validate([
            'DeviceName'    => 'nullable|string|max:100',
            'IPAddress'     => 'nullable|ip',
            'TransInterval' => 'nullable|integer|min:1|max:3600',
        ]);

        $device->update($validated);

        return redirect()->route('devices.show', $sn)
            ->with('success', 'Perangkat berhasil diperbarui.');
    }

    public function destroy(string $sn)
    {
        Device::findOrFail($sn)->delete();

        return redirect()->route('devices.index')
            ->with('success', 'Perangkat dihapus.');
    }

    public function setup()
    {
        // Prioritas: DB → .env → APP_URL
        $serverUrl = Setting::get('iclock_server', config('iclock.server', config('app.url')));
        $parsed    = parse_url($serverUrl);
        $host      = $parsed['host'] ?? 'localhost';
        $port      = $parsed['port'] ?? ($parsed['scheme'] === 'https' ? 443 : 80);
        $scheme    = $parsed['scheme'] ?? 'http';
        $fullUrl   = "{$scheme}://{$host}:{$port}";

        return view('devices.setup', compact('serverUrl', 'host', 'port', 'scheme', 'fullUrl'));
    }

    public function saveSetup(Request $request)
    {
        $request->validate([
            'iclock_server' => 'required|url|max:255',
        ], [
            'iclock_server.required' => 'URL server wajib diisi.',
            'iclock_server.url'      => 'Format URL tidak valid. Contoh: http://192.168.1.100:8765',
        ]);

        Setting::set('iclock_server', rtrim($request->iclock_server, '/'));

        return redirect()->route('devices.setup')
            ->with('success', 'Alamat server berhasil disimpan.');
    }

    public function sendCmd(Request $request, string $sn)
    {
        $request->validate([
            'cmd' => 'required|in:CHECK,INFO,REBOOT,CLEAR LOG,GET OPTION',
        ]);

        Device::findOrFail($sn);
        DeviceCmd::setCmd($sn, $request->input('cmd'));

        return back()->with('success', "Command [{$request->input('cmd')}] dikirim ke mesin.");
    }
}
