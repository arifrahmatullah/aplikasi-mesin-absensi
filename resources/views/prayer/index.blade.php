<x-app-layout>
    <x-slot name="heading">Absen Sholat</x-slot>
    <x-slot name="subheading">Rekap kehadiran sholat lima waktu</x-slot>

    @php
        $prayerColors = [
            'subuh'   => 'bg-indigo-100 text-indigo-700',
            'dzuhur'  => 'bg-yellow-100 text-yellow-700',
            'ashar'   => 'bg-orange-100 text-orange-700',
            'maghrib' => 'bg-red-100 text-red-600',
            'isya'    => 'bg-purple-100 text-purple-700',
        ];
        $prayerBadge = [
            'subuh'   => 'bg-indigo-500',
            'dzuhur'  => 'bg-yellow-500',
            'ashar'   => 'bg-orange-500',
            'maghrib' => 'bg-red-500',
            'isya'    => 'bg-purple-500',
        ];
    @endphp

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700 flex items-center gap-2">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Setting Toleransi -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5">
        <form method="POST" action="{{ route('prayer.tolerance') }}" class="flex flex-wrap items-end gap-4">
            @csrf
            <div>
                <label class="block text-[11px] text-gray-500 mb-1">Toleransi sebelum adzan</label>
                <div class="flex items-center gap-2">
                    <input type="number" name="before_minutes" value="{{ $beforeMinutes }}"
                        min="0" max="60"
                        class="h-9 w-20 px-3 border border-gray-200 rounded-lg text-[13px] text-center focus:outline-none focus:border-[#C8A96E]">
                    <span class="text-[13px] text-gray-500">menit</span>
                </div>
            </div>
            <div>
                <label class="block text-[11px] text-gray-500 mb-1">Toleransi sesudah adzan</label>
                <div class="flex items-center gap-2">
                    <input type="number" name="after_minutes" value="{{ $afterMinutes }}"
                        min="0" max="60"
                        class="h-9 w-20 px-3 border border-gray-200 rounded-lg text-[13px] text-center focus:outline-none focus:border-[#C8A96E]">
                    <span class="text-[13px] text-gray-500">menit</span>
                </div>
            </div>
            <button type="submit"
                class="h-9 px-4 bg-[#111110] text-white text-[12px] font-medium rounded-lg hover:bg-gray-800 transition-colors">
                Simpan Toleransi
            </button>
            <p class="text-[11px] text-gray-400 self-center">
                Mahasiswa bisa absen <strong>{{ $beforeMinutes }} menit sebelum</strong>
                hingga <strong>{{ $afterMinutes }} menit sesudah</strong> adzan
            </p>
        </form>
    </div>

    <!-- Jadwal Sholat Hari Ini -->
    @if ($windows)
        <div class="grid grid-cols-5 gap-3 mb-5">
            @foreach ($windows as $p => $w)
                <div class="bg-white rounded-xl border {{ $w['is_active'] ? 'border-[#C8A96E] ring-1 ring-[#C8A96E]/30' : 'border-gray-100' }} shadow-sm p-4 text-center">
                    <div class="text-[11px] font-semibold uppercase tracking-wide {{ $w['is_active'] ? 'text-[#C8A96E]' : 'text-gray-400' }} mb-1">
                        {{ $w['label'] }}
                        @if ($w['is_active'])
                            <span class="ml-1 inline-block w-1.5 h-1.5 rounded-full bg-[#C8A96E] animate-pulse"></span>
                        @endif
                    </div>
                    <div class="text-[18px] font-bold text-gray-800 mb-2">{{ $w['time'] }}</div>
                    <div class="text-[10px] text-gray-400">
                        {{ $w['window_start'] }} – {{ $w['window_end'] }}
                    </div>
                    <div class="mt-2 text-[12px] font-semibold {{ $w['is_active'] ? 'text-[#C8A96E]' : 'text-gray-500' }}">
                        {{ $stats[$p] ?? 0 }} hadir
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="mb-5 p-4 bg-yellow-50 border border-yellow-200 rounded-xl text-[13px] text-yellow-700">
            Jadwal sholat untuk tanggal <strong>{{ $date }}</strong> belum tersedia.
            Cek koneksi internet untuk mengambil dari API.
        </div>
    @endif

    <!-- Filter -->
    <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] text-gray-500 mb-1">Tanggal</label>
            <input type="date" name="date" value="{{ $date }}"
                class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E]">
        </div>
        <div>
            <label class="block text-[11px] text-gray-500 mb-1">Waktu Sholat</label>
            <select name="prayer" class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] bg-white focus:outline-none focus:border-[#C8A96E]">
                <option value="">Semua waktu</option>
                @foreach (\App\Models\PrayerSchedule::$labels as $val => $lbl)
                    <option value="{{ $val }}" {{ $prayer === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] text-gray-500 mb-1">Cari Mahasiswa</label>
            <input type="text" name="q" value="{{ $q }}"
                class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] w-44 focus:outline-none focus:border-[#C8A96E]"
                placeholder="Nama atau ID...">
        </div>
        <button type="submit" class="h-9 px-4 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity">
            Tampilkan
        </button>
        @if ($q || $prayer || $date !== today()->toDateString())
            <a href="{{ route('prayer.index') }}" class="h-9 px-4 flex items-center text-[12px] text-gray-400 hover:text-gray-600 transition-colors">
                Reset
            </a>
        @endif
    </form>

    <!-- Tabel Rekap -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-x-auto">
        <table class="w-full text-[13px] min-w-[700px]">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-500 w-10">No</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">ID Mesin</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Nama / NIM</th>
                    @foreach (\App\Models\PrayerSchedule::$names as $p)
                        <th class="text-center px-3 py-3 font-medium text-gray-500">
                            <div>{{ \App\Models\PrayerSchedule::$labels[$p] }}</div>
                            @if (isset($windows[$p]))
                                <div class="text-[10px] font-normal text-gray-400">{{ $windows[$p]['time'] }}</div>
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($summary as $i => $row)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $row['user']->badgenumber }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-gray-800">{{ $row['user']->name ?: '—' }}</div>
                            @if ($row['user']->nim)
                                <div class="text-[11px] font-mono text-[#C8A96E]">{{ $row['user']->nim }}</div>
                            @else
                                <div class="text-[11px] text-gray-300">NIM belum tertaut</div>
                            @endif
                        </td>
                        @foreach (\App\Models\PrayerSchedule::$names as $p)
                            <td class="px-3 py-3 text-center">
                                @if ($att = $row['prayers'][$p])
                                    <div class="inline-flex flex-col items-center gap-0.5">
                                        <span class="w-6 h-6 rounded-full {{ $prayerBadge[$p] }} flex items-center justify-center">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </span>
                                        <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($att->check_time)->format('H:i') }}</span>
                                    </div>
                                @else
                                    <span class="w-6 h-6 rounded-full bg-gray-100 inline-flex items-center justify-center">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                                    </span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + count(\App\Models\PrayerSchedule::$names) }}"
                            class="px-5 py-12 text-center text-gray-400">
                            Belum ada data absen sholat untuk tanggal ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
