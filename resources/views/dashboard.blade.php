<x-app-layout>
    <x-slot name="heading">Dashboard</x-slot>
    <x-slot name="subheading">Ringkasan sistem absensi</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Perangkat -->
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[12px] font-medium text-gray-500 uppercase tracking-wide">Perangkat</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['devices_total'] }}</div>
            <div class="text-[12px] text-green-600 mt-1">{{ $stats['devices_online'] }} online</div>
        </div>

        <!-- Hadir Hari Ini -->
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[12px] font-medium text-gray-500 uppercase tracking-wide">Hadir Hari Ini</span>
                <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['today_count'] }}</div>
            <div class="text-[12px] text-gray-400 mt-1">record absensi</div>
        </div>

        <!-- Total Pegawai -->
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[12px] font-medium text-gray-500 uppercase tracking-wide">Pengguna Mesin</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['user_count'] }}</div>
            <div class="text-[12px] text-gray-400 mt-1">terdaftar di mesin</div>
        </div>

        <!-- Total Absensi -->
        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[12px] font-medium text-gray-500 uppercase tracking-wide">Total Absensi</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_att']) }}</div>
            <div class="text-[12px] text-gray-400 mt-1">semua waktu</div>
        </div>
    </div>

    <!-- Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <!-- Status Perangkat -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                <h2 class="text-[13px] font-semibold text-gray-800">Status Perangkat</h2>
                <a href="{{ route('devices.index') }}" class="text-[12px] text-[#C8A96E] hover:opacity-75">Lihat semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse ($devices as $device)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <div class="text-[13px] font-medium text-gray-800">{{ $device->DeviceName ?? $device->SN }}</div>
                            <div class="text-[11px] text-gray-400">SN: {{ $device->SN }}</div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[11px] text-gray-400">
                                {{ $device->LastActivity ? \Carbon\Carbon::parse($device->LastActivity)->diffForHumans() : 'Belum pernah' }}
                            </span>
                            @if ($device->isOnline())
                                <span class="badge-online px-2 py-0.5 rounded-full text-[10px] font-medium">Online</span>
                            @else
                                <span class="badge-offline px-2 py-0.5 rounded-full text-[10px] font-medium">Offline</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-[13px] text-gray-400">
                        Belum ada perangkat terdaftar
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Absensi Terbaru -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                <h2 class="text-[13px] font-semibold text-gray-800">Absensi Terbaru</h2>
                <a href="{{ route('attendance.index') }}" class="text-[12px] text-[#C8A96E] hover:opacity-75">Lihat semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @php
                    $checktypeLabels = [0=>'Masuk',1=>'Pulang',2=>'Istirahat Keluar',3=>'Istirahat Masuk',4=>'Lembur Masuk',5=>'Lembur Pulang'];
                    $checktypeColors = [0=>'bg-green-100 text-green-700',1=>'bg-red-100 text-red-600',2=>'bg-yellow-100 text-yellow-700',3=>'bg-blue-100 text-blue-700',4=>'bg-purple-100 text-purple-700',5=>'bg-orange-100 text-orange-700'];
                @endphp
                @forelse ($recentAttendances as $att)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <div class="text-[13px] font-medium text-gray-800">ID: {{ $att->employee_id }}</div>
                            <div class="text-[11px] text-gray-400">{{ \Carbon\Carbon::parse($att->checktime)->format('d M Y, H:i') }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium {{ $checktypeColors[$att->checktype] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $checktypeLabels[$att->checktype] ?? 'Tidak diketahui' }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-[13px] text-gray-400">
                        Belum ada data kehadiran
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
