<x-app-layout>
    <x-slot name="heading">Edit Pengguna Mesin</x-slot>
    <x-slot name="subheading">{{ $user->name }} · ID: {{ $user->badgenumber }}</x-slot>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700 flex items-center gap-2">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-xl space-y-4">

        <!-- Form Edit -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <form method="POST" action="{{ route('users.update', $user->userid) }}">
                @csrf @method('PATCH')

                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">
                        ID Pegawai (PIN) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="badgenumber" value="{{ old('badgenumber', $user->badgenumber) }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E] @error('badgenumber') border-red-400 @enderror"
                        required>
                    @error('badgenumber') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E] @error('name') border-red-400 @enderror"
                        required>
                    @error('name') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Password Mesin <span class="font-normal text-gray-400">(opsional)</span></label>
                    <input type="text" name="Password" value="{{ old('Password', $user->Password) }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E]"
                        placeholder="Kosongkan jika tidak diubah">
                </div>

                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Nomor Kartu <span class="font-normal text-gray-400">(opsional)</span></label>
                    <input type="text" name="Card" value="{{ old('Card', $user->Card) }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg font-mono text-[13px] focus:outline-none focus:border-[#C8A96E]">
                </div>

                <div class="mb-6">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5">Hak Akses</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="Privilege" value="0" {{ old('Privilege', $user->Privilege) == '0' ? 'checked' : '' }} class="accent-[#C8A96E]">
                            <span class="text-[13px] text-gray-700">User biasa</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="Privilege" value="14" {{ old('Privilege', $user->Privilege) == '14' ? 'checked' : '' }} class="accent-[#C8A96E]">
                            <span class="text-[13px] text-gray-700">Admin mesin</span>
                        </label>
                    </div>
                </div>

                <!-- Simpan sekaligus push ke mesin -->
                @if ($devices->count())
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <div class="text-[13px] font-medium text-gray-700 mb-3 flex items-center gap-2">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#C8A96E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                            Perbarui juga di mesin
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
                    </div>
                @endif

                <div class="flex items-center gap-3">
                    <button type="submit" class="px-5 py-2.5 bg-[#C8A96E] text-white text-[13px] font-medium rounded-lg hover:opacity-90 transition-opacity">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('users.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-600 text-[13px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Kirim ulang ke mesin (manual sync) -->
        @if ($devices->count())
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <h2 class="text-[13px] font-semibold text-gray-800 mb-1">Kirim Ulang ke Mesin</h2>
                <p class="text-[12px] text-gray-400 mb-4">Push data pegawai ini tanpa mengubah data — berguna jika mesin baru ditambahkan.</p>
                <form method="POST" action="{{ route('users.sync', $user->userid) }}">
                    @csrf
                    <div class="space-y-2 mb-4">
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
                    @error('devices') <p class="mb-2 text-[12px] text-red-500">{{ $message }}</p> @enderror
                    <button type="submit"
                        class="px-4 py-2 bg-[#111110] text-white text-[12px] font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        Kirim ke Mesin Terpilih
                    </button>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>
