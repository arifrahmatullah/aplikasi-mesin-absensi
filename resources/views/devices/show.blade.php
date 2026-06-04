<x-app-layout>
    <x-slot name="heading">{{ $device->DeviceName ?? $device->SN }}</x-slot>
    <x-slot name="subheading">Detail mesin absen · SN: {{ $device->SN }}</x-slot>
    <x-slot name="actions">
        @if ($device->isOnline())
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[11px] font-medium bg-green-100 text-green-700">
                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Online
            </span>
        @else
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-500">
                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Offline
            </span>
        @endif
    </x-slot>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        <!-- Info Perangkat -->
        <div class="lg:col-span-2 space-y-4">

            <!-- Info Card -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h2 class="text-[13px] font-semibold text-gray-800 mb-4">Informasi Perangkat</h2>
                <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-[13px]">
                    @php
                        $infoFields = [
                            'Serial Number'  => $device->SN,
                            'Nama'           => $device->DeviceName,
                            'IP Address'     => $device->IPAddress,
                            'Platform'       => $device->Platform,
                            'Firmware'       => $device->FWVersion,
                            'Push Version'   => $device->PushVersion,
                            'Algoritma FP'   => $device->AlgVer,
                            'Flash Size'     => $device->FlashSize ? $device->FlashSize . ' MB' : null,
                            'Pengguna'       => $device->UserCount,
                            'Sidik Jari'     => $device->FPCount,
                            'Transaksi'      => $device->TransactionCount ? number_format($device->TransactionCount) : null,
                            'ATTLOGStamp'    => $device->LogStamp,
                            'OPERLOGStamp'   => $device->OpLogStamp,
                            'Interval Push'  => $device->TransInterval ? $device->TransInterval . ' detik' : null,
                        ];
                    @endphp
                    @foreach ($infoFields as $label => $value)
                        <div>
                            <div class="text-gray-400 text-[11px] mb-0.5">{{ $label }}</div>
                            <div class="font-medium text-gray-700 font-mono text-[12px]">{{ $value ?? '—' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Edit Form -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h2 class="text-[13px] font-semibold text-gray-800 mb-4">Edit Perangkat</h2>
                <form method="POST" action="{{ route('devices.update', $device->SN) }}">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-[12px] text-gray-500 mb-1">Nama Perangkat</label>
                            <input type="text" name="DeviceName" value="{{ $device->DeviceName }}"
                                class="w-full h-9 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E]">
                        </div>
                        <div>
                            <label class="block text-[12px] text-gray-500 mb-1">IP Address</label>
                            <input type="text" name="IPAddress" value="{{ $device->IPAddress }}"
                                class="w-full h-9 px-3 border border-gray-200 rounded-lg text-[13px] font-mono focus:outline-none focus:border-[#C8A96E]">
                        </div>
                        <div>
                            <label class="block text-[12px] text-gray-500 mb-1">Interval Push (detik)</label>
                            <input type="number" name="TransInterval" value="{{ $device->TransInterval }}" min="1" max="3600"
                                class="w-full h-9 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E]">
                        </div>
                    </div>
                    <button type="submit"
                        class="px-4 py-2 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Absensi Terbaru dari mesin ini -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-50">
                    <h2 class="text-[13px] font-semibold text-gray-800">Absensi Terbaru</h2>
                </div>
                <table class="w-full text-[13px]">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-5 py-2.5 text-[11px] font-medium text-gray-500">ID Pegawai</th>
                            <th class="text-left px-5 py-2.5 text-[11px] font-medium text-gray-500">Waktu</th>
                            <th class="text-left px-5 py-2.5 text-[11px] font-medium text-gray-500">Status</th>
                            <th class="text-left px-5 py-2.5 text-[11px] font-medium text-gray-500">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @php
                            $ctLabels = [0=>'Masuk',1=>'Pulang',2=>'Istirahat Keluar',3=>'Istirahat Masuk',4=>'Lembur Masuk',5=>'Lembur Pulang'];
                            $ctColors = [0=>'bg-green-100 text-green-700',1=>'bg-red-100 text-red-600',2=>'bg-yellow-100 text-yellow-700',3=>'bg-blue-100 text-blue-700',4=>'bg-purple-100 text-purple-700',5=>'bg-orange-100 text-orange-700'];
                        @endphp
                        @forelse ($attendances as $att)
                            <tr>
                                <td class="px-5 py-2.5 font-mono text-xs">{{ $att->employee_id }}</td>
                                <td class="px-5 py-2.5 text-gray-600">{{ \Carbon\Carbon::parse($att->checktime)->format('d M Y, H:i:s') }}</td>
                                <td class="px-5 py-2.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium {{ $ctColors[$att->checktype] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $ctLabels[$att->checktype] ?? $att->checktype }}
                                    </span>
                                </td>
                                <td class="px-5 py-2.5 text-gray-400 text-[12px]">{{ $att->verifycode ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sidebar Kanan -->
        <div class="space-y-4">

            <!-- Kirim Command -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h2 class="text-[13px] font-semibold text-gray-800 mb-4">Kirim Command</h2>
                <form method="POST" action="{{ route('devices.cmd', $device->SN) }}">
                    @csrf
                    <select name="cmd"
                        class="w-full h-9 px-3 border border-gray-200 rounded-lg text-[13px] mb-3 focus:outline-none focus:border-[#C8A96E] bg-white">
                        <option value="DATA QUERY USERINFO PIN=*">QUERY USER — Ambil semua user</option>
                        <option value="CHECK">CHECK — Sinkronisasi data</option>
                        <option value="INFO">INFO — Info perangkat</option>
                        <option value="REBOOT">REBOOT — Restart mesin</option>
                        <option value="CLEAR LOG">CLEAR LOG — Hapus log mesin</option>
                        <option value="GET OPTION">GET OPTION — Baca konfigurasi</option>
                    </select>
                    <button type="submit"
                        class="w-full py-2 bg-[#111110] text-white text-[12px] font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        Kirim Command
                    </button>
                </form>
            </div>

            <!-- Riwayat Command -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="px-5 py-4 border-b border-gray-50">
                    <h2 class="text-[13px] font-semibold text-gray-800">Riwayat Command</h2>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse ($cmds as $cmd)
                        <div class="px-5 py-3">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[12px] font-medium font-mono text-gray-700">{{ $cmd->CmdContent }}</span>
                                @if ($cmd->CmdOverTime)
                                    <span class="text-[10px] font-medium px-1.5 py-0.5 rounded {{ $cmd->CmdReturn == 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                        {{ $cmd->CmdReturn == 0 ? 'OK' : 'ERR' }}
                                    </span>
                                @elseif ($cmd->CmdTransTime)
                                    <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-700">Terkirim</span>
                                @else
                                    <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-gray-100 text-gray-500">Antri</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-gray-400">
                                {{ \Carbon\Carbon::parse($cmd->CmdCommitTime)->format('d M, H:i') }}
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-[13px] text-gray-400">Belum ada command</div>
                    @endforelse
                </div>
            </div>

            <!-- Hapus Perangkat -->
            <div class="bg-white rounded-xl border border-red-100 shadow-sm p-5">
                <h2 class="text-[13px] font-semibold text-red-600 mb-2">Hapus Perangkat</h2>
                <p class="text-[12px] text-gray-400 mb-3">Tindakan ini tidak dapat dibatalkan. Semua data terkait akan ikut terhapus.</p>
                <form method="POST" action="{{ route('devices.destroy', $device->SN) }}"
                    onsubmit="return confirm('Yakin hapus perangkat {{ $device->SN }}?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="w-full py-2 border border-red-200 text-red-500 text-[12px] font-medium rounded-lg hover:bg-red-50 transition-colors">
                        Hapus Perangkat
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
