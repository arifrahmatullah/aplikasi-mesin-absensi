<x-app-layout>
    <x-slot name="heading">Pengguna Mesin</x-slot>
    <x-slot name="subheading">Daftar pengguna yang terdaftar di mesin absen</x-slot>
    <x-slot name="actions">
        <a href="{{ route('users.import') }}"
           class="inline-flex items-center gap-2 px-3 py-2 bg-gray-100 text-gray-700 text-[12px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            Import Excel
        </a>
        <a href="{{ route('users.create') }}"
           class="inline-flex items-center gap-2 px-3 py-2 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Pengguna
        </a>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-[13px] text-green-700 flex items-center gap-2">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-[13px] text-red-600">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tarik dari Mesin -->
    @php $devices = \App\Models\Device::orderBy('SN')->get(['SN','DeviceName','LastActivity']); @endphp
    @if ($devices->count())
        <div class="mb-4 bg-white rounded-xl border border-gray-100 shadow-sm p-4">
            <div class="flex flex-wrap gap-4">
                {{-- SDK Pull (langsung, direkomendasikan) --}}
                <form method="POST" action="{{ route('users.pull.sdk') }}" class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] text-gray-500 mb-1">
                            Tarik langsung via SDK
                            <span class="ml-1 px-1.5 py-0.5 bg-green-100 text-green-700 rounded text-[10px] font-medium">Direkomendasikan</span>
                        </label>
                        <select name="sn" class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] bg-white focus:outline-none focus:border-[#C8A96E] min-w-[200px]">
                            @foreach ($devices as $dev)
                                <option value="{{ $dev->SN }}">{{ $dev->DeviceName ?? $dev->SN }} ({{ $dev->SN }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                        class="h-9 px-4 bg-[#C8A96E] text-white text-[12px] font-medium rounded-lg hover:opacity-90 transition-opacity flex items-center gap-2">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Tarik Semua User
                    </button>
                </form>

                {{-- iClock Pull (via command queue) --}}
                <form method="POST" action="{{ route('users.pull') }}" class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] text-gray-500 mb-1">Tarik via protokol mesin</label>
                        <select name="sn" class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] bg-white focus:outline-none focus:border-[#C8A96E] min-w-[200px]">
                            @foreach ($devices as $dev)
                                <option value="{{ $dev->SN }}">{{ $dev->DeviceName ?? $dev->SN }} ({{ $dev->SN }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                        class="h-9 px-4 bg-[#111110] text-white text-[12px] font-medium rounded-lg hover:bg-gray-800 transition-colors flex items-center gap-2">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/>
                            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                        </svg>
                        Kirim Command
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Search -->
    <form method="GET" class="mb-4 flex gap-3">
        <input type="text" name="q" value="{{ request('q') }}"
            class="h-9 px-3 border border-gray-200 rounded-lg text-[13px] w-64 focus:outline-none focus:border-[#C8A96E]"
            placeholder="Cari nama atau ID...">
        <button type="submit" class="h-9 px-4 bg-gray-100 text-gray-600 text-[12px] font-medium rounded-lg hover:bg-gray-200 transition-colors">
            Cari
        </button>
        @if(request('q'))
            <a href="{{ route('users.index') }}" class="h-9 px-4 flex items-center text-[12px] text-gray-400 hover:text-gray-600">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-[13px]">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">ID Pegawai</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Nama</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Hak Akses</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Kartu</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-500">Sumber</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-gray-700">{{ $user->badgenumber }}</td>
                        <td class="px-5 py-3.5 font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="px-5 py-3.5">
                            @if ($user->Privilege == 14)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-red-100 text-red-600">Admin</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500">User</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs text-gray-400">{{ $user->Card ?: '—' }}</td>
                        <td class="px-5 py-3.5">
                            @if ($user->SN)
                                <span class="text-[11px] text-gray-400">Mesin: <code class="font-mono">{{ $user->SN }}</code></span>
                            @else
                                <span class="text-[11px] text-[#C8A96E]">Aplikasi</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right flex items-center justify-end gap-3">
                            <a href="{{ route('users.edit', $user->userid) }}"
                               class="text-[12px] text-gray-500 hover:text-gray-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('users.destroy', $user->userid) }}"
                                onsubmit="return confirm('Hapus pegawai {{ addslashes($user->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-[12px] text-red-400 hover:text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                            Belum ada data pegawai
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($users->hasPages())
            <div class="px-5 py-4 border-t border-gray-50">{{ $users->links() }}</div>
        @endif
    </div>
</x-app-layout>
