<x-app-layout>
    <x-slot name="heading">Tambah Perangkat</x-slot>
    <x-slot name="subheading">Daftarkan mesin absen baru secara manual</x-slot>

    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <form method="POST" action="{{ route('devices.store') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5" for="SN">
                        Serial Number <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="SN" name="SN" value="{{ old('SN') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg text-[13px] font-mono focus:outline-none focus:border-[#C8A96E] focus:ring-1 focus:ring-[#C8A96E]/20 @error('SN') border-red-400 @enderror"
                        placeholder="Contoh: AABBCC123456" required>
                    @error('SN')
                        <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5" for="DeviceName">
                        Nama Perangkat
                    </label>
                    <input type="text" id="DeviceName" name="DeviceName" value="{{ old('DeviceName') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-[#C8A96E] focus:ring-1 focus:ring-[#C8A96E]/20"
                        placeholder="Contoh: Mesin Lobby Utama">
                </div>

                <div class="mb-6">
                    <label class="block text-[13px] font-medium text-gray-700 mb-1.5" for="IPAddress">
                        IP Address
                    </label>
                    <input type="text" id="IPAddress" name="IPAddress" value="{{ old('IPAddress') }}"
                        class="w-full h-10 px-3 border border-gray-200 rounded-lg text-[13px] font-mono focus:outline-none focus:border-[#C8A96E] focus:ring-1 focus:ring-[#C8A96E]/20 @error('IPAddress') border-red-400 @enderror"
                        placeholder="192.168.1.100">
                    @error('IPAddress')
                        <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                        class="px-5 py-2.5 bg-[#C8A96E] text-white text-[13px] font-medium rounded-lg hover:opacity-90 transition-opacity">
                        Simpan Perangkat
                    </button>
                    <a href="{{ route('devices.index') }}"
                        class="px-5 py-2.5 bg-gray-100 text-gray-600 text-[13px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
