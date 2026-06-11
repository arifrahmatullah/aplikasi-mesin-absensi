<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Mesin Absen Tazkia') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link.active { background: rgba(200,169,110,0.12); color: #C8A96E; }
        .sidebar-link.active svg { stroke: #C8A96E; }
        .badge-online  { background:#DCFCE7; color:#16A34A; }
        .badge-offline { background:#F3F4F6; color:#6B7280; }
    </style>
    {{ $styles ?? '' }}
</head>
<body class="bg-gray-50 text-gray-900">

<div class="flex h-screen overflow-hidden">

    <!-- ── Sidebar ── -->
    <aside class="w-60 flex-shrink-0 bg-[#111110] flex flex-col">
        <!-- Brand -->
        <div class="px-5 py-6 border-b border-white/5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center"
                     style="background:linear-gradient(135deg,#C8A96E,#E8C98A)">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#111110" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2C9.8 2 8 3.8 8 6v1"/><path d="M12 2c2.2 0 4 1.8 4 4v1"/>
                        <path d="M9 9v7c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2V9"/>
                        <path d="M6 11c-.6 0-1-.4-1-1V8c0-.6.4-1 1-1"/><path d="M18 11c.6 0 1-.4 1-1V8c0-.6-.4-1-1-1"/>
                        <path d="M12 18v4"/><path d="M9 22h6"/>
                    </svg>
                </div>
                <div>
                    <div class="text-[13px] font-semibold text-white">Mesin Absen</div>
                    <div class="text-[10px] text-gray-500 uppercase tracking-widest">Universitas Tazkia</div>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('devices.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('devices.*') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    <line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/>
                </svg>
                Perangkat
            </a>

            <a href="{{ route('users.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                Pengguna Mesin
            </a>

            <a href="{{ route('prayer.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('prayer.*') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2a7 7 0 0 1 7 7c0 5-7 13-7 13S5 14 5 9a7 7 0 0 1 7-7z"/>
                    <circle cx="12" cy="9" r="2.5"/>
                </svg>
                Absen Sholat
            </a>

            <a href="{{ route('attendance.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    <path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/>
                    <path d="M8 18h.01"/><path d="M12 18h.01"/>
                </svg>
                Kehadiran
            </a>

            <a href="{{ route('mahasiswa.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
                Mahasiswa
            </a>

            <div class="pt-4 pb-1 px-3">
                <span class="text-[10px] text-gray-600 uppercase tracking-widest font-medium">Sistem</span>
            </div>

            <a href="{{ route('devices.setup') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('devices.setup') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/><path d="M4.93 4.93a10 10 0 0 0 0 14.14"/>
                </svg>
                Konfigurasi Mesin
            </a>

            <a href="{{ route('profile.edit') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
                Profil
            </a>
        </nav>

        <!-- User -->
        <div class="px-4 py-4 border-t border-white/5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-7 h-7 rounded-full bg-[#C8A96E]/20 flex items-center justify-center flex-shrink-0">
                        <span class="text-[11px] font-semibold text-[#C8A96E]">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[12px] font-medium text-gray-300 truncate">{{ auth()->user()->name ?? '' }}</div>
                        <div class="text-[10px] text-gray-500 truncate">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="text-gray-500 hover:text-gray-300 transition-colors ml-2 flex-shrink-0">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ── Main Content ── -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Bar -->
        <header class="bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 class="text-[15px] font-semibold text-gray-900">{{ $heading ?? 'Dashboard' }}</h1>
                @isset($subheading)
                    <p class="text-[12px] text-gray-400 mt-0.5">{{ $subheading }}</p>
                @endisset
            </div>
            <div class="flex items-center gap-3">
                {{ $actions ?? '' }}
                <div class="text-[12px] text-gray-400">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
{{ $scripts ?? '' }}
</body>
</html>
