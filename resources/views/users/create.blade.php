<x-app-layout>
    <x-slot name="heading">Tambah Pengguna Mesin</x-slot>
    <x-slot name="subheading">Daftarkan pengguna baru ke sistem dan kirim ke mesin</x-slot>

    <div class="max-w-xl space-y-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <!-- ID Pegawai -->
                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">
                        ID Pegawai (PIN) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="badgenumber" value="{{ old('badgenumber') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E] @error('badgenumber') border-red-400 @enderror"
                        placeholder="Contoh: 001 atau E001" required>
                    @error('badgenumber')
                        <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-[11px] text-gray-400">Angka unik yang dipakai mesin untuk mengenali pegawai ini.</p>
                </div>

                <!-- Nama -->
                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E] @error('name') border-red-400 @enderror"
                        placeholder="Nama pegawai" required>
                    @error('name')
                        <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password mesin (opsional) -->
                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">
                        Password Mesin
                        <span class="font-normal text-gray-400">(opsional)</span>
                    </label>
                    <input type="text" name="Password" value="{{ old('Password') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E]"
                        placeholder="Kosongkan jika tidak pakai password">
                    <p class="mt-1 text-[11px] text-gray-400">Password untuk verifikasi angka di mesin (bukan password login aplikasi).</p>
                </div>

                <!-- Nomor Kartu (opsional) -->
                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">
                        Nomor Kartu
                        <span class="font-normal text-gray-400">(opsional)</span>
                    </label>
                    <input type="text" name="Card" value="{{ old('Card') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E]"
                        placeholder="Nomor kartu RFID jika ada">
                </div>

                <!-- Hak Akses -->
                <div class="mb-6">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Hak Akses</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="Privilege" value="0" {{ old('Privilege', '0') == '0' ? 'checked' : '' }}
                                class="accent-[#C8A96E]">
                            <span class="text-[13px] text-gray-700">User biasa</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="Privilege" value="14" {{ old('Privilege') == '14' ? 'checked' : '' }}
                                class="accent-[#C8A96E]">
                            <span class="text-[13px] text-gray-700">Admin mesin</span>
                        </label>
                    </div>
                </div>

                <!-- Kirim ke mesin -->
                @if ($devices->count())
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="text-[13px] font-medium text-gray-700 mb-3 flex items-center gap-2">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#C8A96E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                            Kirim ke Mesin
                            <span class="font-normal text-gray-400">(opsional)</span>
                        </div>
                        <div class="space-y-2">
                            @foreach ($devices as $device)
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="devices[]" value="{{ $device->SN }}"
                                        {{ in_array($device->SN, old('devices', [])) ? 'checked' : '' }}
                                        class="rounded accent-[#C8A96E]">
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
                        <p class="mt-2 text-[11px] text-gray-400">Mesin offline tetap bisa dipilih — command akan dieksekusi saat mesin aktif kembali.</p>
                    </div>
                @endif

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="px-5 py-2.5 bg-[#C8A96E] text-white text-[13px] font-medium rounded-lg hover:opacity-90 transition-opacity">
                        Simpan Pegawai
                    </button>
                    <a href="{{ route('users.index') }}"
                        class="px-5 py-2.5 bg-gray-100 text-gray-600 text-[13px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
