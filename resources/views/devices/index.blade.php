<x-app-layout>
    <x-slot name="heading">Perangkat</x-slot>
    <x-slot name="subheading">Daftar mesin absen terdaftar</x-slot>
    <x-slot name="actions">
        <a href="{{ route('devices.setup') }}"
           class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 text-gray-700 text-[12px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/><path d="M4.93 4.93a10 10 0 0 0 0 14.14"/>
            </svg>
            Konfigurasi API
        </a>
        <a href="{{ route('devices.create') }}"
           class="inline-flex items-center gap-2 px-3 py-2 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Perangkat
        </a>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-[13px]">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Serial Number</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Nama</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">IP Address</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Firmware</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Aktivitas Terakhir</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($devices as $device)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs font-medium text-gray-700">{{ $device->SN }}</td>
                        <td class="px-5 py-3.5 text-gray-800">{{ $device->DeviceName ?? '—' }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs text-gray-500">{{ $device->IPAddress ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-gray-500">{{ $device->FWVersion ?? '—' }}</td>
                        <td class="px-5 py-3.5 text-gray-500">
                            {{ $device->LastActivity ? \Carbon\Carbon::parse($device->LastActivity)->diffForHumans() : 'Belum pernah' }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($device->isOnline())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                    Online
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-gray-100 text-gray-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    Offline
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('devices.show', $device->SN) }}"
                               class="text-[12px] text-[#C8A96E] hover:opacity-75 font-medium">Detail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                            Belum ada perangkat terdaftar
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($devices->hasPages())
            <div class="px-5 py-4 border-t border-gray-50">
                {{ $devices->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
