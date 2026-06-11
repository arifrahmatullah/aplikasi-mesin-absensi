<x-app-layout>
    <x-slot name="heading">Detail Mahasiswa</x-slot>
    <x-slot name="subheading">{{ $nim }}</x-slot>

    <x-slot name="actions">
        <a href="{{ route('mahasiswa.index') }}"
           class="h-8 px-3 flex items-center gap-1.5 text-[12px] text-gray-500 border border-gray-200 rounded-lg hover:border-gray-300 hover:text-gray-700 transition-colors">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali
        </a>
    </x-slot>

    @php
        $statusColors = [
            'AKTIF'       => 'bg-green-100 text-green-700',
            'CUTI'        => 'bg-yellow-100 text-yellow-700',
            'TIDAK AKTIF' => 'bg-red-100 text-red-600',
            'LULUS'       => 'bg-blue-100 text-blue-700',
        ];
        $statusAktif = $student['statusAktif'] ?? '—';
        $badgeClass  = $statusColors[strtoupper($statusAktif)] ?? 'bg-gray-100 text-gray-500';

        $genderLabel = match(strtoupper((string)($student['jenisKelamin'] ?? ''))) {
            'L', 'LAKI-LAKI', 'MALE', 'PRIA'    => 'Laki-laki',
            'P', 'PEREMPUAN', 'FEMALE', 'WANITA' => 'Perempuan',
            default => $student['jenisKelamin'] ?? '—',
        };

        $fieldRow = function(string $label, mixed $value) {
            $display = ($value !== null && $value !== '') ? $value : '—';
            return "<div class='flex flex-col gap-0.5'><span class='text-[11px] text-gray-400 uppercase tracking-wide'>{$label}</span><span class='text-[13px] text-gray-800'>{$display}</span></div>";
        };
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Kartu Identitas --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                {{-- Avatar --}}
                <div class="flex flex-col items-center text-center mb-5">
                    @if (!empty($student['foto']))
                        <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] ?? '' }}"
                             class="w-20 h-20 rounded-full object-cover border-2 border-[#C8A96E]/30 mb-3">
                    @else
                        <div class="w-20 h-20 rounded-full bg-[#C8A96E]/10 flex items-center justify-center mb-3 border-2 border-[#C8A96E]/20">
                            <span class="text-[28px] font-bold text-[#C8A96E]">
                                {{ strtoupper(substr($student['nama'] ?? 'M', 0, 1)) }}
                            </span>
                        </div>
                    @endif
                    <h2 class="text-[15px] font-semibold text-gray-900">{{ $student['nama'] ?? '—' }}</h2>
                    <p class="text-[12px] font-mono text-gray-400 mt-0.5">{{ $student['nim'] ?? $nim }}</p>
                    <span class="mt-2 inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $badgeClass }}">
                        {{ $statusAktif }}
                    </span>
                </div>

                <hr class="border-gray-100 mb-4">

                <div class="space-y-3.5 text-left">
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Program Studi</span>
                        <span class="text-[13px] text-gray-800">{{ $student['prodi'] ?? '—' }}</span>
                        @if (!empty($student['program']))
                            <span class="block text-[11px] text-gray-400">{{ $student['program'] }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Angkatan</span>
                        <span class="text-[13px] text-gray-800">{{ $student['angkatan'] ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Jenis Kelamin</span>
                        <span class="text-[13px] text-gray-800">{{ $genderLabel }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Lengkap --}}
        <div class="lg:col-span-2 flex flex-col gap-4">

            {{-- Data Pribadi --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-[12px] font-semibold text-gray-500 uppercase tracking-wider mb-4">Data Pribadi</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Tempat Lahir</span>
                        <span class="text-[13px] text-gray-800">{{ $student['tempatLahir'] ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Tanggal Lahir</span>
                        <span class="text-[13px] text-gray-800">
                            @if (!empty($student['tanggalLahir']))
                                {{ \Carbon\Carbon::parse($student['tanggalLahir'])->translatedFormat('d F Y') }}
                            @else —
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">NIK</span>
                        <span class="text-[13px] font-mono text-gray-800">{{ $student['nik'] ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">NISN</span>
                        <span class="text-[13px] font-mono text-gray-800">{{ $student['nisn'] ?? '—' }}</span>
                    </div>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-[12px] font-semibold text-gray-500 uppercase tracking-wider mb-4">Kontak</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Email Tazkia</span>
                        <span class="text-[13px] text-gray-800">{{ $student['emailTazkia'] ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">No. Telepon</span>
                        <span class="text-[13px] text-gray-800">{{ $student['teleponSeluler'] ?? '—' }}</span>
                    </div>
                </div>
            </div>

            {{-- Data Akademik --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h3 class="text-[12px] font-semibold text-gray-500 uppercase tracking-wider mb-4">Data Akademik</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Tanggal Masuk</span>
                        <span class="text-[13px] text-gray-800">
                            @if (!empty($student['tanggalMasuk']))
                                {{ \Carbon\Carbon::parse($student['tanggalMasuk'])->translatedFormat('d F Y') }}
                            @else —
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-400 uppercase tracking-wide block">Status Matrikulasi</span>
                        <span class="text-[13px] text-gray-800">{{ $student['statusMatrikulasi'] ?? '—' }}</span>
                    </div>
                </div>
            </div>

            {{-- Field tambahan yang mungkin ada di respons tapi belum dipetakan --}}
            @php
                $shown = ['id','nim','nama','prodi','program','angkatan','jenisKelamin','statusAktif',
                          'tempatLahir','tanggalLahir','nik','nisn','emailTazkia','teleponSeluler',
                          'tanggalMasuk','statusMatrikulasi','foto'];
                $extra = collect($student)->except($shown)->filter(fn($v) => $v !== null && $v !== '');
            @endphp
            @if ($extra->isNotEmpty())
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <h3 class="text-[12px] font-semibold text-gray-500 uppercase tracking-wider mb-4">Informasi Lainnya</h3>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($extra as $key => $value)
                            <div>
                                <span class="text-[11px] text-gray-400 uppercase tracking-wide block">{{ $key }}</span>
                                <span class="text-[13px] text-gray-800">{{ is_array($value) ? json_encode($value) : $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
