<x-app-layout>
    <x-slot name="heading">Kehadiran</x-slot>
    <x-slot name="subheading">Semua data absensi dari mesin</x-slot>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('attendance.index') }}"
          class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4">
        <div class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-[11px] text-gray-500 mb-1">ID / Nama Pegawai</label>
                <input type="text" name="q" value="{{ request('q') }}"
                    class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] w-44 focus:outline-none focus:border-[#C8A96E]"
                    placeholder="Cari ID atau nama...">
            </div>
            <div>
                <label class="block text-[11px] text-gray-500 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}"
                    class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E]">
            </div>
            <div>
                <label class="block text-[11px] text-gray-500 mb-1">Mesin</label>
                <select name="sn" class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] bg-white focus:outline-none focus:border-[#C8A96E]">
                    <option value="">Semua mesin</option>
                    @foreach ($devices as $dev)
                        <option value="{{ $dev->SN }}" {{ request('sn') === $dev->SN ? 'selected' : '' }}>
                            {{ $dev->DeviceName ?? $dev->SN }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] text-gray-500 mb-1">Status</label>
                <select name="checktype" class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] bg-white focus:outline-none focus:border-[#C8A96E]">
                    <option value="">Semua</option>
                    <option value="0" {{ request('checktype') === '0' ? 'selected' : '' }}>Masuk</option>
                    <option value="1" {{ request('checktype') === '1' ? 'selected' : '' }}>Pulang</option>
                    <option value="2" {{ request('checktype') === '2' ? 'selected' : '' }}>Istirahat Keluar</option>
                    <option value="3" {{ request('checktype') === '3' ? 'selected' : '' }}>Istirahat Masuk</option>
                    <option value="4" {{ request('checktype') === '4' ? 'selected' : '' }}>Lembur Masuk</option>
                    <option value="5" {{ request('checktype') === '5' ? 'selected' : '' }}>Lembur Pulang</option>
                </select>
            </div>
            <button type="submit"
                class="h-9 px-4 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity">
                Filter
            </button>
            @if (request()->hasAny(['q','date','sn','checktype']))
                <a href="{{ route('attendance.index') }}"
                   class="h-9 px-4 bg-gray-100 text-gray-600 text-[12px] font-medium rounded-lg hover:bg-gray-200 transition-colors flex items-center">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-50 flex items-center justify-between">
            <span class="text-[12px] text-gray-500">
                Total: <strong class="text-gray-800">{{ number_format($attendances->total()) }}</strong> record
            </span>
        </div>
        <table class="w-full text-[13px]">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">No</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">ID Pegawai</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Nama</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Mesin (SN)</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Waktu Check</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @php
                    $ctLabels = [0=>'Masuk',1=>'Pulang',2=>'Istirahat Keluar',3=>'Istirahat Masuk',4=>'Lembur Masuk',5=>'Lembur Pulang'];
                    $ctColors = [0=>'bg-green-100 text-green-700',1=>'bg-red-100 text-red-600',2=>'bg-yellow-100 text-yellow-700',3=>'bg-blue-100 text-blue-700',4=>'bg-purple-100 text-purple-700',5=>'bg-orange-100 text-orange-700'];
                    $offset = ($attendances->currentPage() - 1) * $attendances->perPage();
                @endphp
                @forelse ($attendances as $i => $att)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 text-gray-400">{{ $offset + $i + 1 }}</td>
                        <td class="px-5 py-3 font-mono text-xs font-medium text-gray-800">{{ $att->employee_id }}</td>
                        <td class="px-5 py-3 text-gray-700">
                            {{ $att->userInfo?->name ?: '—' }}
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ $att->sn }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ \Carbon\Carbon::parse($att->checktime)->format('d M Y, H:i:s') }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-medium {{ $ctColors[$att->checktype] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $ctLabels[$att->checktype] ?? 'Tidak diketahui' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-400 text-[12px]">{{ $att->verifycode ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                            Belum ada data kehadiran
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($attendances->hasPages())
            <div class="px-5 py-4 border-t border-gray-50">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
