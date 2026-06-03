<x-app-layout>
    <x-slot name="heading">Konfigurasi Mesin</x-slot>
    <x-slot name="subheading">Panduan menghubungkan Solution X107 ke server ini</x-slot>
    <x-slot name="actions">
        <a href="{{ route('devices.index') }}"
           class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 text-gray-600 text-[12px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
            ← Kembali
        </a>
    </x-slot>

    <div class="max-w-2xl space-y-4">

        @if (session('success'))
            <div class="px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700 flex items-center gap-2">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Form ubah server URL -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-50">
                <h2 class="text-[13px] font-semibold text-gray-800">Alamat Server</h2>
                <p class="text-[12px] text-gray-400 mt-0.5">Ubah langsung dari sini tanpa perlu edit file <code class="font-mono">.env</code></p>
            </div>
            <form method="POST" action="{{ route('devices.setup.save') }}" class="p-5">
                @csrf
                <div class="flex gap-3 items-start">
                    <div class="flex-1">
                        <input type="url" name="iclock_server" value="{{ $serverUrl }}"
                            class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E] focus:ring-1 focus:ring-[#C8A96E]/20 @error('iclock_server') border-red-400 @enderror"
                            placeholder="http://192.168.1.100:8765">
                        @error('iclock_server')
                            <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-[11px] text-gray-400">Format: <code class="font-mono">http://[IP]:[PORT]</code> — gunakan IP jaringan lokal, bukan 127.0.0.1</p>
                    </div>
                    <button type="submit"
                        class="h-10 px-4 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity flex-shrink-0">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <!-- Nilai yang harus dimasukkan ke mesin -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-50">
                <h2 class="text-[13px] font-semibold text-gray-800">Nilai yang Dimasukkan ke Mesin</h2>
                <p class="text-[12px] text-gray-400 mt-0.5">Buka menu <strong>Pengaturan Server cloud</strong> di X107, isi field-field berikut</p>
            </div>

            <!-- Preview tampilan mesin -->
            <div class="p-5">
                <div class="rounded-xl overflow-hidden border-2 border-gray-800 bg-[#0a1628] shadow-xl max-w-sm mx-auto mb-5">
                    <!-- Title bar mesin -->
                    <div class="bg-[#1a3a6e] px-4 py-2.5 text-center">
                        <span class="text-white text-[13px] font-medium">Pengaturan Server cloud</span>
                    </div>
                    <!-- Rows -->
                    <div class="divide-y divide-white/5">
                        @php
                            $rows = [
                                ['label' => 'Server Mode',            'value' => 'ADMS',          'fixed' => true],
                                ['label' => 'Aktifkan nama domain',   'value' => 'OFF',           'fixed' => true],
                                ['label' => 'Alamat server',          'value' => $host,           'fixed' => false, 'highlight' => true],
                                ['label' => 'Server port',            'value' => $port,           'fixed' => false, 'highlight' => true],
                                ['label' => 'Enable Proxy Server',    'value' => 'OFF',           'fixed' => true],
                                ['label' => 'HTTPS',                  'value' => 'OFF',           'fixed' => true],
                            ];
                        @endphp
                        @foreach ($rows as $row)
                            <div class="flex items-center justify-between px-4 py-2.5 {{ isset($row['highlight']) && $row['highlight'] ? 'bg-[#E8961A]/20' : '' }}">
                                <span class="text-[12px] {{ isset($row['highlight']) && $row['highlight'] ? 'text-[#f0b429] font-semibold' : 'text-blue-200' }}">
                                    {{ $row['label'] }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="text-[12px] font-mono {{ isset($row['highlight']) && $row['highlight'] ? 'text-white font-bold' : 'text-gray-300' }}">
                                        {{ $row['value'] }}
                                    </span>
                                    @if(!$row['fixed'])
                                        <button onclick="copyText('{{ $row['value'] }}', this)"
                                            class="text-[10px] px-1.5 py-0.5 bg-[#C8A96E]/20 text-[#C8A96E] rounded hover:bg-[#C8A96E]/40 transition-colors">
                                            salin
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Field detail dengan copy button -->
                <div class="space-y-3">
                    <!-- Alamat server -->
                    <div class="flex items-center gap-3 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0 text-[11px] font-bold text-amber-700">1</div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[11px] text-amber-700 font-semibold mb-0.5">Alamat server</div>
                            <code class="text-[14px] font-mono font-bold text-gray-800">{{ $host }}</code>
                        </div>
                        <button onclick="copyText('{{ $host }}', this)"
                            class="h-9 px-3 bg-white border border-amber-200 text-gray-600 text-[12px] font-medium rounded-lg hover:bg-amber-50 transition-colors flex items-center gap-1.5 flex-shrink-0">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            Salin
                        </button>
                    </div>

                    <!-- Server port -->
                    <div class="flex items-center gap-3 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0 text-[11px] font-bold text-amber-700">2</div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[11px] text-amber-700 font-semibold mb-0.5">Server port</div>
                            <code class="text-[14px] font-mono font-bold text-gray-800">{{ $port }}</code>
                        </div>
                        <button onclick="copyText('{{ $port }}', this)"
                            class="h-9 px-3 bg-white border border-amber-200 text-gray-600 text-[12px] font-medium rounded-lg hover:bg-amber-50 transition-colors flex items-center gap-1.5 flex-shrink-0">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            Salin
                        </button>
                    </div>

                    <!-- Field lain: biarkan -->
                    <div class="p-3 bg-gray-50 border border-gray-100 rounded-xl text-[12px] text-gray-500">
                        <strong class="text-gray-700">Field lainnya</strong> biarkan seperti default:
                        Server Mode = <strong>ADMS</strong> · domain = OFF · Proxy = OFF · HTTPS = OFF
                    </div>
                </div>
            </div>
        </div>

        <!-- Langkah-langkah di mesin -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-50">
                <h2 class="text-[13px] font-semibold text-gray-800">Langkah-langkah di Mesin X107</h2>
            </div>
            <div class="p-5">
                <ol class="space-y-4">
                    @php $steps = [
                        ['title' => 'Tekan tombol M/OK',
                         'desc'  => 'Tekan tombol <strong>M/OK</strong> di keypad mesin untuk masuk ke menu utama.'],
                        ['title' => 'Pilih menu Comm.',
                         'desc'  => 'Navigasi ke <strong>Comm.</strong> menggunakan tombol panah, tekan M/OK.'],
                        ['title' => 'Pilih "Pengaturan Server cloud"',
                         'desc'  => 'Cari opsi <strong>Pengaturan Server cloud</strong> (Cloud Server Settings), tekan M/OK.'],
                        ['title' => 'Ubah "Alamat server"',
                         'desc'  => 'Pilih baris <strong>Alamat server</strong> (akan berwarna kuning seperti foto), hapus IP lama, masukkan: <code class="font-mono text-[#C8A96E] bg-gray-100 px-1.5 py-0.5 rounded text-[12px]">'. $host .'</code>'],
                        ['title' => 'Ubah "Server port"',
                         'desc'  => 'Pilih baris <strong>Server port</strong>, ubah menjadi: <code class="font-mono text-[#C8A96E] bg-gray-100 px-1.5 py-0.5 rounded text-[12px]">'. $port .'</code>'],
                        ['title' => 'Server Mode pastikan ADMS',
                         'desc'  => 'Pastikan <strong>Server Mode</strong> bernilai <strong>ADMS</strong> — ini adalah mode protokol yang digunakan server ini.'],
                        ['title' => 'Tekan M/OK & ESC untuk simpan',
                         'desc'  => 'Tekan <strong>M/OK</strong> untuk konfirmasi setiap field, lalu <strong>ESC</strong> untuk kembali dan menyimpan.'],
                        ['title' => 'Tunggu koneksi',
                         'desc'  => 'Mesin akan otomatis terhubung. Dalam beberapa detik, perangkat dengan SN mesin akan muncul di <a href="'. route('devices.index') .'" class="text-[#C8A96E] hover:underline">halaman Perangkat</a>.'],
                    ]; @endphp

                    @foreach ($steps as $i => $step)
                        <li class="flex gap-4">
                            <div class="flex-shrink-0 w-7 h-7 rounded-full bg-[#111110] text-white text-[11px] font-bold flex items-center justify-center mt-0.5">
                                {{ $i + 1 }}
                            </div>
                            <div>
                                <div class="text-[13px] font-semibold text-gray-800 mb-0.5">{{ $step['title'] }}</div>
                                <div class="text-[13px] text-gray-500 leading-relaxed">{!! $step['desc'] !!}</div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <!-- Info SN -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex gap-3 items-start">
            <svg class="flex-shrink-0 mt-0.5" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2"/>
                <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
            </svg>
            <div class="text-[13px] text-gray-600">
                <strong class="text-gray-800">Serial Number (SN) mesin</strong> bisa dilihat di stiker bagian belakang mesin (contoh: <code class="font-mono bg-gray-100 px-1 rounded">BZD5253400111</code>).
                SN ini akan otomatis tercatat sebagai ID perangkat di sistem saat mesin pertama kali terhubung.
            </div>
        </div>

        <!-- Peringatan jaringan -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex gap-3">
            <svg class="flex-shrink-0 mt-0.5" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div class="text-[13px] text-amber-800">
                <strong>Syarat koneksi:</strong> Mesin dan server harus berada dalam satu jaringan lokal (LAN/WiFi), atau server sudah memiliki IP publik yang bisa diakses mesin.
                Ganti <code class="font-mono bg-amber-100 px-1 rounded">ICLOCK_SERVER</code> di file <code class="font-mono bg-amber-100 px-1 rounded">.env</code> jika IP server berubah.
            </div>
        </div>
    </div>

    <x-slot name="scripts">
    <script>
        function copyText(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                const original = btn.innerHTML;
                btn.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Tersalin`;
                btn.classList.add('text-green-600');
                setTimeout(() => { btn.innerHTML = original; btn.classList.remove('text-green-600'); }, 1800);
            });
        }
    </script>
    </x-slot>
</x-app-layout>
