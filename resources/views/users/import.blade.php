<x-app-layout>
    <x-slot name="heading">Import Pengguna Mesin</x-slot>
    <x-slot name="subheading">Upload file Excel/CSV untuk import data pengguna massal</x-slot>

    <div class="max-w-xl space-y-4">

        <!-- Download Template -->
        <div class="bg-[#111110] rounded-xl p-4 flex items-center justify-between">
            <div>
                <div class="text-[13px] font-semibold text-white">Download Template Excel</div>
                <div class="text-[11px] text-gray-400 mt-0.5">Format siap pakai, tinggal isi data pegawai</div>
            </div>
            <a href="{{ route('users.template') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity flex-shrink-0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Download Template
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <form method="POST" action="{{ route('users.import.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Upload file -->
                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">
                        File Excel / CSV <span class="text-red-500">*</span>
                    </label>
                    <div id="dropzone"
                        class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center cursor-pointer hover:border-[#C8A96E] transition-colors"
                        onclick="document.getElementById('fileInput').click()">
                        <svg class="mx-auto mb-3 text-gray-300" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/>
                        </svg>
                        <p class="text-[13px] text-gray-500" id="fileLabel">Klik untuk pilih file atau drag & drop</p>
                        <p class="text-[11px] text-gray-400 mt-1">xlsx, xls, csv — maks 5MB</p>
                    </div>
                    <input type="file" id="fileInput" name="file" accept=".xlsx,.xls,.csv" class="hidden"
                        onchange="document.getElementById('fileLabel').textContent = this.files[0]?.name ?? 'Pilih file'">
                    @error('file')
                        <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Format kolom -->
                <div class="mb-5 p-4 bg-gray-50 rounded-xl border border-gray-100 text-[12px]">
                    <div class="font-semibold text-gray-700 mb-2">Format kolom yang dikenali:</div>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-gray-500">
                        <div><code class="font-mono text-[#C8A96E]">ID Pegawai / PIN / NIM / NIP / No</code> — ID unik <span class="text-red-500">*wajib</span></div>
                        <div><code class="font-mono text-[#C8A96E]">Nama / Name / Nama Lengkap</code> — nama pegawai</div>
                        <div><code class="font-mono text-[#C8A96E]">Card / No Kartu</code> — nomor kartu RFID</div>
                        <div><code class="font-mono text-[#C8A96E]">Password</code> — password mesin</div>
                    </div>
                    <p class="mt-2 text-gray-400">Header tidak case-sensitive. Kolom lain diabaikan.</p>
                </div>

                <!-- Push ke mesin (opsional) -->
                @if ($devices->count())
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="text-[13px] font-medium text-gray-700 mb-3 flex items-center gap-2">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#C8A96E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                            Kirim ke Mesin Setelah Import
                            <span class="font-normal text-gray-400">(opsional)</span>
                        </div>
                        <div class="space-y-2">
                            @foreach ($devices as $device)
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="devices[]" value="{{ $device->SN }}" class="rounded accent-[#C8A96E]">
                                    <span class="text-[13px] text-gray-700">
                                        {{ $device->DeviceName ?? $device->SN }}
                                        <span class="text-gray-400 font-mono text-[11px]">({{ $device->SN }})</span>
                                    </span>
                                    @if ($device->isOnline())
                                        <span class="text-[10px] text-green-600 font-medium">● Online</span>
                                    @else
                                        <span class="text-[10px] text-gray-400">○ Offline</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="px-5 py-2.5 bg-[#C8A96E] text-white text-[13px] font-medium rounded-lg hover:opacity-90 transition-opacity">
                        Import Sekarang
                    </button>
                    <a href="{{ route('users.index') }}"
                        class="px-5 py-2.5 bg-gray-100 text-gray-600 text-[13px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Contoh format -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-[13px] font-semibold text-gray-800 mb-3">Contoh Format Excel</h3>
            <div class="overflow-x-auto">
                <table class="text-[12px] w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 border border-gray-100">ID Pegawai</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 border border-gray-100">Nama</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 border border-gray-100">No Kartu</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 border border-gray-100">Password</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ([['1','Ahmad Fauzi','',''],['2','Siti Rahayu','1234567890',''],['3','Budi Santoso','','1234']] as $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td class="px-3 py-2 text-gray-600 border border-gray-100 font-mono">{{ $cell ?: '—' }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
