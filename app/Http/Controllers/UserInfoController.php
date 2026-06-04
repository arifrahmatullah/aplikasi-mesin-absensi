<?php

namespace App\Http\Controllers;

use App\Exports\UserTemplateExport;
use App\Imports\UserInfoImport;
use App\Models\Device;
use App\Models\DeviceCmd;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class UserInfoController extends Controller
{
    public function index(Request $request)
    {
        $query = UserInfo::query()->orderBy('badgenumber');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('badgenumber', 'like', '%' . $request->q . '%')
                  ->orWhere('name', 'like', '%' . $request->q . '%');
            });
        }

        $users = $query->paginate(50)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $devices = Device::orderBy('SN')->get(['SN', 'DeviceName']);
        return view('users.create', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'badgenumber' => 'required|string|max:20|unique:user_infos,badgenumber',
            'name'        => 'required|string|max:100',
            'Password'    => 'nullable|string|max:50',
            'Card'        => 'nullable|string|max:50',
            'Privilege'   => 'required|integer|in:0,14',
            'devices'     => 'nullable|array',
            'devices.*'   => 'exists:devices,SN',
        ], [
            'badgenumber.unique' => 'ID pegawai sudah digunakan.',
        ]);

        $user = UserInfo::create([
            'badgenumber' => $validated['badgenumber'],
            'name'        => $validated['name'],
            'Password'    => $validated['Password'] ?? '',
            'Card'        => $validated['Card'] ?? '',
            'Privilege'   => $validated['Privilege'],
        ]);

        // Push ke mesin yang dipilih
        foreach ($request->input('devices', []) as $sn) {
            DeviceCmd::setCmd($sn, $this->buildUserCmd($user));
        }

        $pushed = count($request->input('devices', []));
        return redirect()->route('users.index')
            ->with('success', "Pegawai {$user->name} berhasil ditambahkan" . ($pushed ? " dan dikirim ke {$pushed} mesin." : '.'));
    }

    public function edit(int $userid)
    {
        $user    = UserInfo::findOrFail($userid);
        $devices = Device::orderBy('SN')->get(['SN', 'DeviceName']);
        return view('users.edit', compact('user', 'devices'));
    }

    public function update(Request $request, int $userid)
    {
        $user = UserInfo::findOrFail($userid);

        $validated = $request->validate([
            'badgenumber' => 'required|string|max:20|unique:user_infos,badgenumber,' . $userid . ',userid',
            'name'        => 'required|string|max:100',
            'Password'    => 'nullable|string|max:50',
            'Card'        => 'nullable|string|max:50',
            'Privilege'   => 'required|integer|in:0,14',
            'devices'     => 'nullable|array',
            'devices.*'   => 'exists:devices,SN',
        ]);

        $user->update([
            'badgenumber' => $validated['badgenumber'],
            'name'        => $validated['name'],
            'Password'    => $validated['Password'] ?? '',
            'Card'        => $validated['Card'] ?? '',
            'Privilege'   => $validated['Privilege'],
        ]);

        foreach ($request->input('devices', []) as $sn) {
            DeviceCmd::setCmd($sn, $this->buildUserCmd($user->fresh()));
        }

        $pushed = count($request->input('devices', []));
        return redirect()->route('users.index')
            ->with('success', "Data {$user->name} diperbarui" . ($pushed ? " dan dikirim ke {$pushed} mesin." : '.'));
    }

    public function destroy(int $userid)
    {
        $user = UserInfo::findOrFail($userid);
        $name = $user->name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "Pegawai {$name} dihapus.");
    }

    public function sync(Request $request, int $userid)
    {
        $request->validate([
            'devices'   => 'required|array|min:1',
            'devices.*' => 'exists:devices,SN',
        ], ['devices.required' => 'Pilih minimal satu mesin.']);

        $user = UserInfo::findOrFail($userid);

        foreach ($request->input('devices') as $sn) {
            DeviceCmd::setCmd($sn, $this->buildUserCmd($user));
        }

        $count = count($request->input('devices'));
        return back()->with('success', "Data {$user->name} dikirim ke {$count} mesin.");
    }

    public function downloadTemplate()
    {
        return Excel::download(new UserTemplateExport(), 'template-pegawai.xlsx');
    }

    public function importForm()
    {
        $devices = Device::orderBy('SN')->get(['SN', 'DeviceName']);
        return view('users.import', compact('devices'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file'    => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'devices' => 'nullable|array',
        ], [
            'file.required' => 'Pilih file Excel/CSV terlebih dahulu.',
            'file.mimes'    => 'Format file harus xlsx, xls, atau csv.',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        $import = new UserInfoImport();
        Excel::import($import, $request->file('file'));

        // Push ke mesin yang dipilih
        $pushed  = 0;
        $devices = $request->input('devices', []);
        if (! empty($devices)) {
            $users = UserInfo::all();
            foreach ($devices as $sn) {
                foreach ($users as $user) {
                    DeviceCmd::setCmd($sn, $this->buildUserCmd($user));
                }
            }
            $pushed = count($devices);
        }

        $msg = "Import selesai: {$import->imported} pegawai berhasil diimpor.";
        if ($import->skipped > 0) {
            $msg .= " {$import->skipped} baris dilewati (tidak ada ID).";
        }
        if ($pushed > 0) {
            $msg .= " Data dikirim ke {$pushed} mesin.";
        }

        return redirect()->route('users.index')->with('success', $msg);
    }

    public function pullFromDevice(Request $request)
    {
        $request->validate([
            'sn' => 'required|exists:devices,SN',
        ], ['sn.required' => 'Pilih mesin terlebih dahulu.']);

        $sn = $request->input('sn');

        // Set UserInfoStamp=0 di DB → handshake berikutnya server kirim UserInfoStamp=0
        // → mesin push semua user data via POST table=USERINFO
        Device::where('SN', $sn)->update(['UserInfoStamp' => 0]);

        return back()->with('success', "Permintaan data pegawai dikirim. Mesin akan mengirim data saat koneksi berikutnya (5–15 detik). Refresh halaman ini setelah itu.");
    }

    // ── Format command DATA UPDATE USERINFO untuk protokol iClock ──
    private function buildUserCmd(UserInfo $user): string
    {
        $pri    = $user->Privilege ?? 0;
        $passwd = $user->Password  ?? '';
        $card   = $user->Card      ?? '';

        return "DATA UPDATE USERINFO PIN={$user->badgenumber}\tName={$user->name}\tPri={$pri}\tPasswd={$passwd}\tCard={$card}\tGrp=1\tTZ=0000000000000000\tVerify=0\tViceCard=";
    }
}
