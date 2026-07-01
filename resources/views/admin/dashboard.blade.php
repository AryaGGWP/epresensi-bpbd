<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - e-Presensi BPBD</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    </style>
</head>

<body class="bg-slate-100 text-slate-800 font-sans antialiased" 
      x-data="{ sidebarOpen: localStorage.getItem('sidebarState') !== 'false' }" 
      x-init="$watch('sidebarOpen', val => localStorage.setItem('sidebarState', val))">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR (Mode Timbul & Oval) -->
        <!-- SIDEBAR (Logo BPBD Asli & Transisi Flawless) -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-slate-900 text-white flex flex-col transition-all duration-300 ease-in-out z-50 flex-shrink-0 shadow-[20px_0_60px_rgba(0,0,0,0.3)] relative rounded-r-2xl border-r border-slate-700/50 overflow-hidden">
            
            <!-- Logo Header -->
            <div class="h-16 flex items-center px-5 border-b border-slate-800/80 font-bold text-xl tracking-tight whitespace-nowrap overflow-hidden transition-all duration-300" :class="sidebarOpen ? 'justify-start' : 'justify-center'">
                <!-- The Flash kita pensiunkan, ganti pake Logo BPBD -->
                <img src="{{ asset('logo-bpbd.png') }}" alt="Logo BPBD" class="h-8 w-8 object-contain flex-shrink-0 transition-all duration-300 drop-shadow-sm" :class="sidebarOpen ? 'mr-3 scale-100' : 'mr-0 scale-110'">
                
                <!-- Teks BPBD Admin -->
                <span class="transition-all duration-300 origin-left" :class="sidebarOpen ? 'opacity-100 scale-100 w-auto' : 'opacity-0 scale-90 w-0 overflow-hidden'">BPBD Admin</span>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto overflow-x-hidden">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Dashboard' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Dashboard</span>
                </a>
                
                <!-- Data Pegawai -->
                <a href="{{ route('admin.pegawai') }}" class="{{ request()->routeIs('admin.pegawai*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Data Pegawai' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Data Pegawai</span>
                </a>

                <!-- Zona Presensi Multi -->
                <a href="{{ route('admin.locations.index') }}" class="{{ request()->is('admin/locations*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Zona Presensi Multi' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Zona Presensi</span>
                </a>

                <!-- Manajemen Shift -->
                <a href="{{ route('admin.shifts.index') }}" class="{{ request()->routeIs('admin.shifts*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Manajemen Shift' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Manajemen Shift</span>
                </a>

                <!-- Jadwal Presensi -->
                <a href="{{ route('admin.schedules.index') }}" class="{{ request()->routeIs('admin.schedules*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Jadwal Presensi' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Jadwal Presensi</span>
                </a>

                <!-- Monitor Presensi -->
                <a href="{{ route('admin.presences.index') }}" class="{{ request()->routeIs('admin.presences.index*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Monitor Presensi' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Monitor Presensi</span>
                </a>

                <!-- Rekap Presensi -->
                <a href="{{ route('admin.presences.rekap') }}" class="{{ request()->routeIs('admin.presences.rekap') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Rekap Presensi' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Rekap Presensi</span>
                </a>

                <!-- Kelola Pengumuman -->
                <a href="{{ route('admin.announcements.index') }}" class="{{ request()->routeIs('admin.announcements.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Kelola Pengumuman' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Pengumuman</span>
                </a>

                <div class="my-4 border-t border-slate-700/50"></div>
                
                <!-- Bantuan & FAQ -->
                <a href="{{ route('admin.faq') }}" class="{{ request()->routeIs('admin.faq') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} flex items-center px-3 py-3 rounded-xl transition-colors font-medium relative group overflow-hidden" :title="!sidebarOpen ? 'Bantuan & FAQ' : ''">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-3 w-auto' : 'opacity-0 ml-0 w-0'">Bantuan & FAQ</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800/80 bg-slate-900/50">
                <form id="form-logout" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="w-full flex items-center justify-center px-3 py-3 bg-slate-800 hover:bg-red-500 hover:shadow-lg hover:shadow-red-500/30 text-slate-300 hover:text-white rounded-xl transition-all duration-300 font-medium group overflow-hidden" :title="!sidebarOpen ? 'Logout' : ''">
                        <svg class="w-6 h-6 flex-shrink-0 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="whitespace-nowrap transition-all duration-300" :class="sidebarOpen ? 'opacity-100 ml-2 w-auto' : 'opacity-0 ml-0 w-0'">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-hidden relative">
            
            <header class="h-16 bg-white/90 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-6 z-10 sticky top-0 shadow-sm">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">
                            @if(request()->routeIs('admin.schedules*')) Kelola Jadwal
                            @elseif(request()->routeIs('admin.pegawai*')) Manajemen Pegawai
                            @elseif(request()->routeIs('admin.announcements*')) Kelola Pengumuman
                            @else Ringkasan Hari Ini @endif
                        </h1>
                        @if(request()->routeIs('admin.dashboard'))
                            <p class="text-xs font-medium text-slate-500">{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-slate-800">Admin BPBD</p>
                            <p class="text-xs text-slate-500">Administrator</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-tr from-orange-500 to-orange-400 shadow-md rounded-full flex items-center justify-center text-white font-bold border-2 border-white ring-2 ring-orange-100">
                            A
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-100/50 flex flex-col">
                
                @hasSection('content')
                    @yield('content')
                
                @else
                    
                   <div class="relative rounded-3xl p-8 lg:p-10 shadow-2xl mb-8 overflow-hidden bg-slate-900 border border-slate-800 isolation-isolate shrink-0">
                        
                        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-[80px] opacity-40 animate-pulse"></div>
                        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-orange-500 rounded-full mix-blend-screen filter blur-[80px] opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
                        
                        <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>

                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                            <div class="text-white max-w-2xl">
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-blue-200 text-xs font-bold uppercase tracking-wider mb-4 backdrop-blur-md shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Admin Workspace
                                </div>
                                <h2 class="text-3xl md:text-4xl font-extrabold mb-4 tracking-tight text-white">Selamat Datang, Administrator! 👋</h2>
                                <p class="text-slate-300 text-lg leading-relaxed font-medium">Sistem e-Presensi BPBD DIY aktif dan berjalan lancar. Pantau kehadiran tim dan kelola data operasional hari ini dengan mudah.</p>
                            </div>
                            <div class="hidden md:flex flex-shrink-0 relative">
                                <div class="w-32 h-32 bg-gradient-to-tr from-blue-500 to-orange-400 rounded-full blur-2xl absolute inset-0 opacity-40 animate-spin-slow"></div>
                                <div class="w-32 h-32 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full flex items-center justify-center relative z-10 shadow-2xl">
                                    <svg class="w-14 h-14 text-white drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-3xl shadow-md border border-transparent hover:shadow-xl hover:border-blue-100 transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-500 shadow-inner">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-500 font-medium uppercase tracking-wide">Total Pegawai</p>
                                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $totalPegawai ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-3xl shadow-md border border-transparent hover:shadow-xl hover:border-emerald-100 transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 shadow-inner">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-500 font-medium uppercase tracking-wide">Hadir Hari Ini</p>
                                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $hadirHariIni ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-3xl shadow-md border border-transparent hover:shadow-xl hover:border-red-100 transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-500 shadow-inner">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-500 font-medium uppercase tracking-wide">Absen / Cuti</p>
                                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $absenCuti ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col gap-8 flex-1">
                        
                        <div class="bg-white rounded-3xl border border-transparent shadow-md p-6 lg:p-8" x-data="{ showAllPresences: false }">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Aktivitas Presensi Terakhir
                                </h3>
                                <a href="{{ route('admin.presences.index') }}" class="relative overflow-hidden group bg-blue-50 px-5 py-2 rounded-full inline-block transition-all shadow-sm">
                                    <span class="absolute inset-0 w-full h-full bg-blue-600 -translate-x-full group-hover:translate-x-0 transition-transform duration-300 ease-out"></span>
                                    <span class="relative z-10 text-sm font-bold text-blue-600 group-hover:text-white transition-colors duration-300">Kelola Presensi &rarr;</span>
                                </a>
                            </div>

                            @if(isset($recentPresences) && $recentPresences->isEmpty())
                                <div class="flex flex-col items-center justify-center py-10 text-slate-400">
                                    <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="font-medium">Belum ada data presensi masuk hari ini.</p>
                                </div>
                            @elseif(isset($recentPresences))
                                <div class="space-y-4">
                                    @foreach($recentPresences as $index => $absen)
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between p-5 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-slate-100 transition-all duration-300 gap-4 group"
                                             @if($index >= 3)
                                                 x-show="showAllPresences"
                                                 x-transition:enter="transition ease-out duration-300 transform"
                                                 x-transition:enter-start="opacity-0 -translate-y-4"
                                                 x-transition:enter-end="opacity-100 translate-y-0"
                                                 x-transition:leave="transition ease-in duration-200 transform"
                                                 x-transition:leave-start="opacity-100 translate-y-0"
                                                 x-transition:leave-end="opacity-0 -translate-y-4"
                                                 style="display: none;"
                                             @endif
                                        >
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-full bg-slate-200 flex-shrink-0 overflow-hidden border-2 border-white shadow-sm group-hover:scale-105 transition-transform">
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($absen->pegawai->nama ?? 'User') }}&background=0D8ABC&color=fff" alt="Avatar" class="w-full h-full object-cover">
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-800 text-sm md:text-base">{{ $absen->pegawai->nama ?? 'Pegawai Tidak Diketahui' }}</p>
                                                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                                                        <span class="text-xs font-medium text-slate-500 bg-white px-2 py-0.5 rounded-md border border-slate-200 flex items-center gap-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                            {{ $absen->schedule?->shift?->nama_shift ?? 'Jadwal Reguler' }}
                                                        </span>
                                                        <span class="text-[11px] text-slate-500 font-medium flex items-center gap-1 bg-white px-2 py-0.5 rounded-md border border-slate-200">
                                                            <svg class="w-3 h-3 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                                            Sesuai Radius Zona
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:text-right flex sm:flex-col items-center sm:items-end justify-between sm:justify-center border-t sm:border-t-0 border-slate-200 pt-3 sm:pt-0">
                                                <span class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider shadow-sm
                                                    {{ in_array($absen->status_kehadiran, ['Hadir', 'Tepat Waktu']) ? 'bg-emerald-100 text-emerald-700' : 
                                                    ($absen->status_kehadiran == 'Telat' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                                    {{ $absen->status_kehadiran }}
                                                </span>
                                                <p class="text-sm font-bold text-slate-700 mt-1.5 flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ \Carbon\Carbon::parse($absen->waktu_absen)->format('H:i') }} <span class="font-normal text-xs text-slate-400">WIB</span>
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if($recentPresences->count() > 3)
                                <div class="mt-8 flex justify-center border-t border-slate-100 pt-6">
                                    <button @click="showAllPresences = !showAllPresences" class="px-6 py-2.5 rounded-full bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 font-bold text-sm transition-all flex items-center gap-2 shadow-sm hover:shadow">
                                        <span x-text="showAllPresences ? 'Sembunyikan Sebagian' : 'Lihat Semua Riwayat Hari Ini ({{ $recentPresences->count() }})'"></span>
                                        <svg class="w-4 h-4 transition-transform duration-300 text-slate-400" :class="showAllPresences ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </button>
                                </div>
                                @endif
                            @endif
                        </div>

                        <div class="bg-white rounded-3xl p-6 lg:p-8 border border-transparent shadow-md flex flex-col" x-data="{ showAllAnnouncements: false }">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="font-bold text-slate-800 text-lg flex items-center gap-2">
                                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                                    Pengumuman Terbaru
                                </h3>
                                <a href="{{ route('admin.announcements.index') }}" class="relative overflow-hidden group bg-orange-50 px-5 py-2 rounded-full inline-block transition-all shadow-sm">
                                    <span class="absolute inset-0 w-full h-full bg-orange-500 -translate-x-full group-hover:translate-x-0 transition-transform duration-300 ease-out"></span>
                                    <span class="relative z-10 text-sm font-bold text-orange-600 group-hover:text-white transition-colors duration-300">Kelola &rarr;</span>
                                </a>
                            </div>

                            @if(isset($announcements) && $announcements->isEmpty())
                                <div class="flex flex-col items-center justify-center py-10 text-center">
                                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <p class="text-slate-500 text-sm font-medium">Belum ada pengumuman hari ini.</p>
                                </div>
                            @elseif(isset($announcements))
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                    @foreach($announcements as $index => $info)
                                        <div class="p-6 rounded-2xl border border-orange-100 bg-gradient-to-br from-orange-50/50 to-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between h-full group relative overflow-hidden"
                                             @if($index >= 3)
                                                 x-show="showAllAnnouncements"
                                                 x-transition:enter="transition ease-out duration-300 transform"
                                                 x-transition:enter-start="opacity-0 -translate-y-4"
                                                 x-transition:enter-end="opacity-100 translate-y-0"
                                                 x-transition:leave="transition ease-in duration-200 transform"
                                                 x-transition:leave-start="opacity-100 translate-y-0"
                                                 x-transition:leave-end="opacity-0 -translate-y-4"
                                                 style="display: none;"
                                             @endif
                                        >
                                            <div class="absolute top-0 right-0 w-16 h-16 bg-orange-100 rounded-bl-full opacity-50 group-hover:scale-110 transition-transform"></div>
                                            <div class="relative z-10">
                                                <h4 class="font-bold text-slate-800 text-sm md:text-base mb-2 group-hover:text-orange-600 transition-colors">{{ $info->judul }}</h4>
                                                <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">{{ $info->isi_pesan }}</p>
                                            </div>
                                            <p class="text-[11px] text-slate-400 font-bold mt-5 uppercase tracking-wider flex items-center gap-1.5 relative z-10">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ $info->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>

                                @if($announcements->count() > 3)
                                <div class="mt-8 flex justify-center border-t border-slate-100 pt-6">
                                    <button @click="showAllAnnouncements = !showAllAnnouncements" class="px-6 py-2.5 rounded-full bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 font-bold text-sm transition-all flex items-center gap-2 shadow-sm hover:shadow">
                                        <span x-text="showAllAnnouncements ? 'Sembunyikan Sebagian' : 'Lihat Semua Pengumuman ({{ $announcements->count() }})'"></span>
                                        <svg class="w-4 h-4 transition-transform duration-300 text-slate-400" :class="showAllAnnouncements ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </button>
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <footer class="mt-auto pt-8 border-t border-slate-200"><footer class="mt-12 pt-8 border-t border-slate-200">
                        <div class="flex flex-col md:flex-row items-center md:items-start justify-between gap-6 text-slate-500 font-medium">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 flex items-center justify-center transition-all duration-500">
                                    <img src="{{ asset('logo-bpbd.png') }}" alt="Logo BPBD" class="w-full h-full object-contain drop-shadow-md">
                                </div>
                                <div>
                                    <p class="text-slate-800 font-black uppercase tracking-wider text-sm">BPBD Provinsi DIY</p>
                                    <p class="text-xs mt-0.5 text-slate-500">Sistem Informasi Manajemen Presensi & Shift Terpadu</p>
                                </div>
                            </div>
                            
                            <div class="text-center md:text-right text-xs leading-relaxed">
                                <p class="font-bold text-slate-700 mb-1">&copy; {{ date('Y') }} Badan Penanggulangan Bencana Daerah DIY.</p>
                                <p>Jl. Kenari No.14A, Semaki, Umbulharjo,</p>
                                <p>Kota Yogyakarta, Daerah Istimewa Yogyakarta 55166.</p>
                                <p class="mt-2 font-bold text-slate-300 flex items-center justify-center md:justify-end gap-1.5">
                                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                (0274) 555836
                            </div>
                        </div>
                    </footer>
                @endif
                
            </div>
        </main>
    </div>

    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Yakin Ingin Keluar?',
                text: "Sesi admin Anda akan berakhir dan harus login kembali.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold',
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-logout').submit();
                }
            })
        }
    </script>
</body>
</html>