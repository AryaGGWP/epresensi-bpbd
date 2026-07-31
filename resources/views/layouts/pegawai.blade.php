<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'e-Presensi BPBD')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased flex h-screen overflow-hidden" 
      x-data="{ sidebarOpen: localStorage.getItem('pegawaiSidebar') !== 'false' }"
      x-init="$watch('sidebarOpen', val => localStorage.setItem('pegawaiSidebar', val))">

    @php
        // Intelijen Pengecek Status Absen Global (V6 - Kunci Masuk, Buka Pulang)
        $absenPegawai = Auth::guard('pegawai')->user();
        $absenJadwal = \App\Models\Schedule::with('shift')->where('pegawai_id', $absenPegawai->id)->whereDate('tanggal', today())->first();
        
        $absenRecord = null;
        if ($absenJadwal) {
            $absenRecord = \App\Models\Presence::where('pegawai_id', $absenPegawai->id)
                ->where('schedule_id', $absenJadwal->id)
                ->first();
        }

        $isBisaAbsen = false;
        $pesanKunci = '';

        if (!$absenJadwal || $absenJadwal->shift_id == 0 || $absenJadwal->shift_id == null) {
            $pesanKunci = 'Hari ini Anda Libur atau bebas tugas! Selamat beristirahat.';
        } elseif ($absenRecord) {
            $st = strtolower(trim($absenRecord->status_kehadiran ?? ''));
            $ket = strtolower(trim($absenRecord->keterangan ?? ''));
            
            if (str_contains($st, 'sakit') || str_contains($ket, 'sakit')) {
                $pesanKunci = 'Anda sedang terdaftar SAKIT hari ini. Semoga lekas sembuh!';
            } elseif (str_contains($st, 'izin') || str_contains($ket, 'izin')) {
                $pesanKunci = 'Anda sedang terdaftar IZIN hari ini. Tidak perlu absen.';
            } elseif (str_contains($st, 'cuti') || str_contains($ket, 'cuti')) {
                $pesanKunci = 'Anda sedang dalam masa CUTI. Selamat beristirahat!';
            } elseif (!empty($absenRecord->jam_pulang)) { 
                $pesanKunci = 'Anda sudah melakukan absen pulang hari ini.';
            } elseif (!empty($absenRecord->waktu_absen) && empty($absenRecord->jam_pulang)) {
                // SUDAH ABSEN MASUK -> BUKA TERUS BIAR BISA PULANG CEPAT
                $isBisaAbsen = true; 
            } else {
                $jMasuk = \Carbon\Carbon::parse($absenJadwal->shift->jam_masuk);
                if (now()->greaterThanOrEqualTo($jMasuk->copy()->subMinutes(15))) {
                    $isBisaAbsen = true; 
                } else {
                    $pesanKunci = 'Belum waktunya Absen Masuk! Anda baru bisa absen 15 menit sebelum shift dimulai (' . $jMasuk->copy()->subMinutes(15)->format('H:i') . ' WIB).';
                }
            }
        } else {
            // BELUM ADA RECORD -> CEK APAKAH SUDAH MASUK BATAS 15 MENIT SEBELUM SHIFT
            $jMasuk = \Carbon\Carbon::parse($absenJadwal->shift->jam_masuk);
            if (now()->greaterThanOrEqualTo($jMasuk->copy()->subMinutes(15))) {
                $isBisaAbsen = true; 
            } else {
                $pesanKunci = 'Belum waktunya Absen Masuk! Anda baru bisa absen 15 menit sebelum shift dimulai (' . $jMasuk->copy()->subMinutes(15)->format('H:i') . ' WIB).';
            }
        }
    @endphp

    <aside class="hidden md:flex flex-col bg-white shadow-[15px_0_50px_rgba(0,0,0,0.05)] z-50 transition-all duration-500 ease-in-out my-4 ml-4 rounded-[2rem] border border-slate-100 flex-shrink-0"
           :class="sidebarOpen ? 'w-72' : 'w-24'">
        
        <div class="h-24 flex items-center justify-center border-b border-slate-50/50 relative">
            <img src="{{ asset('logo-bpbd.png') }}" alt="Logo" class="w-11 h-11 drop-shadow-sm transition-all duration-500" :class="sidebarOpen ? 'mr-3' : 'mr-0'">
            <div class="overflow-hidden transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'w-auto opacity-100' : 'w-0 opacity-0'">
                <h1 class="font-black text-lg tracking-tight text-slate-900 leading-none">BPBD DIY</h1>
                <p class="text-[9px] font-bold text-orange-500 uppercase tracking-widest mt-1">Pegawai Portal</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-3 overflow-y-auto overflow-x-hidden">
            <a href="{{ route('pegawai.dashboard') }}" class="{{ request()->routeIs('pegawai.dashboard') ? 'bg-gradient-to-r from-blue-50 to-transparent text-blue-600 border-l-4 border-blue-600' : 'text-slate-400 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent' }} flex items-center px-4 py-3.5 rounded-r-2xl transition-all font-bold group overflow-hidden" :title="!sidebarOpen ? 'Beranda' : ''">
                <svg class="w-5 h-5 shrink-0 transition-transform group-hover:scale-110" fill="{{ request()->routeIs('pegawai.dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-4 w-auto' : 'opacity-0 ml-0 w-0'">Beranda</span>
            </a>

            <a href="{{ route('pegawai.jadwal') }}" class="{{ request()->routeIs('pegawai.jadwal') ? 'bg-gradient-to-r from-blue-50 to-transparent text-blue-600 border-l-4 border-blue-600' : 'text-slate-400 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent' }} flex items-center px-4 py-3.5 rounded-r-2xl transition-all font-bold group overflow-hidden" :title="!sidebarOpen ? 'Jadwal Kerja' : ''">
                <svg class="w-5 h-5 shrink-0 transition-transform group-hover:scale-110" fill="{{ request()->routeIs('pegawai.jadwal') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-4 w-auto' : 'opacity-0 ml-0 w-0'">Jadwal Kerja</span>
            </a>

            <a href="{{ route('pegawai.riwayat') }}" class="{{ request()->routeIs('pegawai.riwayat') ? 'bg-gradient-to-r from-blue-50 to-transparent text-blue-600 border-l-4 border-blue-600' : 'text-slate-400 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent' }} flex items-center px-4 py-3.5 rounded-r-2xl transition-all font-bold group overflow-hidden" :title="!sidebarOpen ? 'Riwayat Presensi' : ''">
                <svg class="w-5 h-5 shrink-0 transition-transform group-hover:scale-110" fill="{{ request()->routeIs('riwayat') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-4 w-auto' : 'opacity-0 ml-0 w-0'">Riwayat Presensi</span>
            </a>

            <a href="{{ url('/pegawai/pengumuman') }}" class="{{ request()->is('pegawai/pengumuman') ? 'bg-gradient-to-r from-blue-50 to-transparent text-blue-600 border-l-4 border-blue-600' : 'text-slate-400 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent' }} flex items-center px-4 py-3.5 rounded-r-2xl transition-all font-bold group overflow-hidden" :title="!sidebarOpen ? 'Pengumuman' : ''">
                <svg class="w-5 h-5 shrink-0 transition-transform group-hover:scale-110" fill="{{ request()->is('pegawai/pengumuman') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-4 w-auto' : 'opacity-0 ml-0 w-0'">Pengumuman</span>
            </a>

            <a href="{{ route('pegawai.profile') }}" class="{{ request()->routeIs('pegawai.profile') ? 'bg-gradient-to-r from-blue-50 to-transparent text-blue-600 border-l-4 border-blue-600' : 'text-slate-400 hover:bg-slate-50 hover:text-blue-600 border-l-4 border-transparent' }} flex items-center px-4 py-3.5 rounded-r-2xl transition-all font-bold group overflow-hidden" :title="!sidebarOpen ? 'Profil Saya' : ''">
                <svg class="w-5 h-5 shrink-0 transition-transform group-hover:scale-110" fill="{{ request()->routeIs('pegawai.profile') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-4 w-auto' : 'opacity-0 ml-0 w-0'">Profil Saya</span>
            </a>
        </nav>

        <div class="p-4 mb-4 border-t border-slate-50/50">
            <a href="{{ url('/pegawai/faq') }}" class="flex items-center justify-center w-full {{ request()->is('pegawai/faq') ? 'text-blue-600 bg-blue-50' : 'text-slate-400 hover:text-blue-600 hover:bg-blue-50' }} font-bold py-3 mb-2 rounded-2xl transition-all overflow-hidden group" :title="!sidebarOpen ? 'Bantuan & FAQ' : ''">
                <svg class="w-5 h-5 shrink-0 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-2 w-auto' : 'opacity-0 ml-0 w-0'">Bantuan & FAQ</span>
            </a>

            <a href="{{ $isBisaAbsen ? route('pegawai.presensi') : '#' }}" 
               @if(!$isBisaAbsen) onclick="event.preventDefault(); Swal.fire({icon: 'info', title: 'Terkunci!', text: '{{ $pesanKunci }}', confirmButtonColor: '#ea580c', confirmButtonText: 'Mengerti'});" @endif
               class="flex items-center justify-center bg-gradient-to-br from-orange-400 to-orange-600 text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/30 hover:shadow-orange-500/50 hover:-translate-y-1 transition-all group overflow-hidden" :title="!sidebarOpen ? 'Absen Sekarang' : ''">
                <svg class="w-6 h-6 shrink-0 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-2 w-auto' : 'opacity-0 ml-0 w-0'">Absen Sekarang</span>
            </a>

            <!-- TOMBOL LOGOUT DESKTOP/SIDEBAR (DIPERBAIKI) -->
            <form action="{{ route('logout') }}" method="POST" class="mt-2" id="form-logout-desktop">
                @csrf
                <button type="button" onclick="confirmLogout('form-logout-desktop')" class="flex items-center justify-center w-full text-slate-400 hover:text-red-500 hover:bg-red-50 font-bold py-3 rounded-2xl transition-all overflow-hidden group" :title="!sidebarOpen ? 'Logout' : ''">
                    <svg class="w-5 h-5 shrink-0 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="transition-all duration-500 whitespace-nowrap" :class="sidebarOpen ? 'opacity-100 ml-2 w-auto' : 'opacity-0 ml-0 w-0'">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen relative overflow-hidden">
        
        <header class="md:hidden bg-white/90 backdrop-blur-md sticky top-0 z-40 px-6 py-4 flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo-bpbd.png') }}" alt="Logo" class="w-8 h-8 drop-shadow-sm">
                <div>
                    <h1 class="font-extrabold text-sm tracking-tight text-slate-900 leading-none">BPBD DIY</h1>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mt-0.5">e-Presensi</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ url('/pegawai/pengumuman') }}" class="relative p-2.5 text-slate-400 hover:text-orange-500 transition-colors bg-slate-50 hover:bg-orange-50 rounded-full shadow-sm" title="Pengumuman">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                </a>
                
                <a href="{{ url('/pegawai/faq') }}" class="relative p-2.5 text-slate-400 hover:text-blue-600 transition-colors bg-slate-50 hover:bg-blue-50 rounded-full shadow-sm" title="Bantuan">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </a>
                
                <!-- TOMBOL LOGOUT MOBILE (MERAH MENYALA) -->
                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0" id="form-logout-mobile">
                    @csrf
                    <button type="button" onclick="confirmLogout('form-logout-mobile')" class="relative p-2.5 text-white bg-red-500 hover:bg-red-600 transition-colors rounded-full flex items-center justify-center shadow-md shadow-red-500/30" title="Keluar">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </header>

        <header class="hidden md:flex bg-transparent z-40 px-8 pt-8 pb-4 items-center justify-between">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-slate-500 hover:text-blue-600 hover:shadow-md transition-all border border-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div class="hidden lg:block">
                    <p class="text-sm font-bold text-slate-800">{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">Sistem Presensi Logistik</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4 bg-white px-5 py-2.5 rounded-full shadow-sm border border-slate-200">
                <div class="text-right">
                    <p class="text-sm font-extrabold text-slate-800 leading-tight">{{ Auth::guard('pegawai')->user()->nama ?? 'Pegawai' }}</p> 
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tim Logistik & Gudang</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-blue-100 border-2 border-white shadow-sm overflow-hidden shrink-0">
                     <img src="{{ Auth::guard('pegawai')->user()->foto ? asset('profil_pegawai/' . Auth::guard('pegawai')->user()->foto) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::guard('pegawai')->user()->nama ?? 'Pegawai').'&background=1e3a8a&color=fff&bold=true' }}" class="w-full h-full object-cover">
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto px-4 md:px-8 pb-28 md:pb-8 flex flex-col">
            <div class="max-w-5xl mx-auto w-full flex-1 flex flex-col">
                
                @yield('content')
                
                <footer class="hidden md:block mt-auto pt-10 pb-4 text-center">
                    <p class="text-xs font-bold text-slate-400">&copy; {{ date('Y') }} Badan Penanggulangan Bencana Daerah DIY.</p>
                    <p class="text-[10px] text-slate-400 mt-1">Sistem Informasi Presensi & Manajemen Logistik Terpadu.</p>
                </footer>
            </div>
        </main>
        
    </div>

    <!-- NAVBAR BAWAH MOBILE -->
    <nav class="md:hidden fixed bottom-0 w-full bg-white border-t border-slate-200 z-50 px-2 py-2 shadow-[0_-10px_40px_rgba(0,0,0,0.05)] rounded-t-3xl">
        <div class="flex justify-between items-center relative max-w-md mx-auto px-4">
            
            <a href="{{ route('pegawai.dashboard') }}" class="flex flex-col items-center gap-1 w-14 group">
                <div class="p-1.5 rounded-xl transition-all duration-300 {{ request()->routeIs('pegawai.dashboard') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('pegawai.dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <span class="text-[9px] font-bold {{ request()->routeIs('pegawai.dashboard') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">Beranda</span>
            </a>

            <a href="{{ route('pegawai.jadwal') }}" class="flex flex-col items-center gap-1 w-14 group">
                <div class="p-1.5 rounded-xl transition-all duration-300 {{ request()->routeIs('pegawai.jadwal') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('pegawai.jadwal') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-[9px] font-bold {{ request()->routeIs('pegawai.jadwal') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">Jadwal</span>
            </a>

            <!-- TOMBOL ABSEN FIX (Anti Macet & Rute Bener) -->
            <a href="{{ $isBisaAbsen ? route('pegawai.presensi') : '#' }}"
               @if(!$isBisaAbsen) onclick="event.preventDefault(); Swal.fire({icon: 'info', title: 'Terkunci!', text: '{{ $pesanKunci }}', confirmButtonColor: '#ea580c', confirmButtonText: 'Mengerti'});" @endif 
               class="relative -top-6 flex flex-col items-center group z-[999] pointer-events-auto cursor-pointer">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center text-white shadow-xl shadow-orange-500/40 border-4 border-white group-hover:scale-105 group-hover:rotate-12 transition-all duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <span class="text-[10px] font-bold text-orange-600 mt-1">Absen</span>
            </a>

            <a href="{{ route('pegawai.riwayat') }}" class="flex flex-col items-center gap-1 w-14 group">
                <div class="p-1.5 rounded-xl transition-all duration-300 {{ request()->routeIs('riwayat') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('riwayat') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <span class="text-[9px] font-bold {{ request()->routeIs('riwayat') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">Riwayat</span>
            </a>

            <a href="{{ route('pegawai.profile') }}" class="flex flex-col items-center gap-1 w-14 group">
                <div class="p-1.5 rounded-xl transition-all duration-300 {{ request()->routeIs('pegawai.profile') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('pegawai.profile') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <span class="text-[9px] font-bold {{ request()->routeIs('pegawai.profile') ? 'text-blue-600' : 'text-slate-400 group-hover:text-blue-500' }}">Profil</span>
            </a>
            
        </div>
    </nav>

    @stack('scripts')
    
    <!-- SCRIPT ALERT DAN LOGOUT UNIVERSAL (Wajib ada di paling bawah) -->
    <script>
        // Fungsi JS UNIVERSAL untuk tombol logout di HP maupun Desktop
        function confirmLogout(formId) {
            Swal.fire({
                title: 'Keluar Sistem?',
                text: "Anda harus login kembali untuk melakukan absensi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-[2rem] shadow-2xl',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold',
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Alert bawaan dari controller
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Akses Ditolak!',
                    text: '{!! session('error') !!}',
                    confirmButtonColor: '#ea580c'
                });
            @endif

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{!! session('success') !!}',
                    confirmButtonColor: '#10b981'
                });
            @endif
        });
    </script>
</body>
</html>