<x-app-layout>
    <x-slot name="heading">Data Mahasiswa</x-slot>
    <x-slot name="subheading">Sumber: API Dashboard Beasiswa Tazkia</x-slot>

    @php
        $statusColors = [
            'AKTIF'       => 'bg-green-100 text-green-700',
            'CUTI'        => 'bg-yellow-100 text-yellow-700',
            'TIDAK AKTIF' => 'bg-red-100 text-red-600',
            'LULUS'       => 'bg-blue-100 text-blue-700',
        ];
        $genderLabel = fn($g) => match(strtoupper((string)$g)) {
            'L', 'LAKI-LAKI', 'MALE', 'PRIA'      => 'L',
            'P', 'PEREMPUAN', 'FEMALE', 'WANITA'   => 'P',
            default => $g ?? '—',
        };
    @endphp

    {{-- Error / No Key --}}
    @if ($error)
        <div class="mb-5 p-4 rounded-xl border flex items-start gap-3
            {{ $noKey ? 'bg-amber-50 border-amber-200' : 'bg-red-50 border-red-200' }}">
            <svg class="flex-shrink-0 mt-0.5 {{ $noKey ? 'text-amber-500' : 'text-red-400' }}"
                 width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                @if ($noKey)
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                @else
                    <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                @endif
            </svg>
            <div>
                <p class="text-[13px] font-medium {{ $noKey ? 'text-amber-700' : 'text-red-700' }}">
                    {{ $error }}
                </p>
                @if ($noKey)
                    <p class="text-[12px] text-amber-600 mt-1">
                        Buka file <code class="bg-amber-100 px-1 rounded">.env</code> dan isi
                        <code class="bg-amber-100 px-1 rounded">MAHASISWA_API_KEY=&lt;api_key_anda&gt;</code>
                        kemudian restart server.
                    </p>
                @endif
            </div>
        </div>
    @endif

    {{-- Filter bar --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-4 flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-[11px] text-gray-500 mb-1">Cari Mahasiswa</label>
            <input type="text" name="search" value="{{ $search }}"
                class="h-9 w-full px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E]"
                placeholder="Nama atau NIM...">
        </div>
        <div>
            <label class="block text-[11px] text-gray-500 mb-1">Per halaman</label>
            <select name="size" class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] bg-white focus:outline-none focus:border-[#C8A96E]">
                @foreach ([10, 20, 50] as $opt)
                    <option value="{{ $opt }}" {{ $size == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="h-9 px-4 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity">
            Tampilkan
        </button>
        @if ($search)
            <a href="{{ route('mahasiswa.index') }}" class="h-9 px-4 flex items-center text-[12px] text-gray-400 hover:text-gray-600 transition-colors">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-x-auto">

        {{-- Info row --}}
        @if ($meta)
            <div class="px-5 py-3 border-b border-gray-50 flex items-center justify-between">
                <span class="text-[12px] text-gray-400">
                    Total <strong class="text-gray-700">{{ number_format($meta['totalElements']) }}</strong> mahasiswa
                    @if ($search) — hasil pencarian "<em>{{ $search }}</em>" @endif
                </span>
                <span class="text-[12px] text-gray-400">
                    Halaman {{ $meta['currentPage'] }} / {{ $meta['totalPages'] }}
                </span>
            </div>
        @endif

        <table class="w-full text-[13px] min-w-[700px]">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-500 w-10">No</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">NIM</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Nama</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Program Studi</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Angkatan</th>
                    <th class="text-center px-5 py-3 font-medium text-gray-500">JK</th>
                    <th class="text-center px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="text-center px-5 py-3 font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($students as $i => $s)
                    @php
                        $statusAktif = $s['statusAktif'] ?? '—';
                        $badgeClass  = $statusColors[strtoupper($statusAktif)] ?? 'bg-gray-100 text-gray-500';
                        $offset      = ($page - 1) * $size;
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 text-gray-400">{{ $offset + $i + 1 }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-gray-700">{{ $s['nim'] ?? '—' }}</td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $s['nama'] ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">
                            <div>{{ $s['prodi'] ?? '—' }}</div>
                            @if (!empty($s['program']))
                                <div class="text-[11px] text-gray-400">{{ $s['program'] }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $s['angkatan'] ?? '—' }}</td>
                        <td class="px-5 py-3 text-center text-gray-600">{{ $genderLabel($s['jenisKelamin'] ?? '') }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium {{ $badgeClass }}">
                                {{ $statusAktif }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('mahasiswa.show', $s['nim'] ?? $s['id']) }}"
                               class="inline-flex items-center gap-1 text-[12px] text-[#C8A96E] hover:underline">
                                Detail
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                            @if ($error)
                                Data tidak dapat dimuat
                            @elseif ($search)
                                Tidak ditemukan mahasiswa dengan kata kunci "{{ $search }}"
                            @else
                                Belum ada data mahasiswa
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if ($meta && $meta['totalPages'] > 1)
            <div class="px-5 py-4 border-t border-gray-50 flex items-center justify-between">
                <div class="text-[12px] text-gray-400">
                    Menampilkan {{ ($meta['currentPage'] - 1) * $meta['size'] + 1 }}–{{ min($meta['currentPage'] * $meta['size'], $meta['totalElements']) }}
                    dari {{ number_format($meta['totalElements']) }} data
                </div>
                <div class="flex items-center gap-1">
                    {{-- Prev --}}
                    @if ($meta['currentPage'] > 1)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $meta['currentPage'] - 1]) }}"
                           class="h-8 w-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-[#C8A96E] hover:text-[#C8A96E] transition-colors">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        </a>
                    @else
                        <span class="h-8 w-8 flex items-center justify-center rounded-lg border border-gray-100 text-gray-300 cursor-not-allowed">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                        </span>
                    @endif

                    {{-- Page numbers --}}
                    @php
                        $start = max(1, $meta['currentPage'] - 2);
                        $end   = min($meta['totalPages'], $meta['currentPage'] + 2);
                    @endphp
                    @if ($start > 1)
                        <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}"
                           class="h-8 px-3 flex items-center rounded-lg border border-gray-200 text-[12px] text-gray-500 hover:border-[#C8A96E] hover:text-[#C8A96E] transition-colors">1</a>
                        @if ($start > 2)<span class="text-gray-300 text-[12px] px-1">…</span>@endif
                    @endif
                    @for ($p = $start; $p <= $end; $p++)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}"
                           class="h-8 px-3 flex items-center rounded-lg border text-[12px] transition-colors
                               {{ $p === $meta['currentPage'] ? 'bg-[#C8A96E] border-[#C8A96E] text-white font-medium' : 'border-gray-200 text-gray-500 hover:border-[#C8A96E] hover:text-[#C8A96E]' }}">
                            {{ $p }}
                        </a>
                    @endfor
                    @if ($end < $meta['totalPages'])
                        @if ($end < $meta['totalPages'] - 1)<span class="text-gray-300 text-[12px] px-1">…</span>@endif
                        <a href="{{ request()->fullUrlWithQuery(['page' => $meta['totalPages']]) }}"
                           class="h-8 px-3 flex items-center rounded-lg border border-gray-200 text-[12px] text-gray-500 hover:border-[#C8A96E] hover:text-[#C8A96E] transition-colors">{{ $meta['totalPages'] }}</a>
                    @endif

                    {{-- Next --}}
                    @if ($meta['currentPage'] < $meta['totalPages'])
                        <a href="{{ request()->fullUrlWithQuery(['page' => $meta['currentPage'] + 1]) }}"
                           class="h-8 w-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-[#C8A96E] hover:text-[#C8A96E] transition-colors">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    @else
                        <span class="h-8 w-8 flex items-center justify-center rounded-lg border border-gray-100 text-gray-300 cursor-not-allowed">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
