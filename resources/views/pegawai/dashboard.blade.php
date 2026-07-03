@extends('layouts.pegawai')

@section('title', 'Beranda - e-Presensi BPBD')

@section('content')
<div class="py-4 md:py-6 space-y-8 md:space-y-10">
    
    <div class="relative bg-orange-600 rounded-3xl md:rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl shadow-orange-600/30 overflow-hidden min-h-[220px] flex items-center transform transition-all hover:scale-[1.01] mx-0 md:-mx-4 lg:-mx-8 xl:-mx-12">
        
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('gedung-bpbd.jpg') }}" alt="Gedung BPBD" class="w-full h-full object-cover object-right opacity-40 mix-blend-overlay">
            <div class="absolute inset-0 bg-gradient-to-r from-orange-600 via-orange-600/80 to-transparent md:to-orange-600/20"></div>
        </div>
        
        <div class="flex justify-between items-center relative z-10 w-full">
            <div class="flex-1 pr-4 md:pr-6">
                <p class="text-orange-100 text-xs md:text-sm font-bold uppercase tracking-widest mb-2 shadow-sm">Selamat Bertugas,</p>
                <h2 class="text-3xl md:text-5xl font-black tracking-tight drop-shadow-md leading-tight">{{ $pegawai->nama }}</h2>
                <p class="text-xs md:text-sm text-orange-50 mt-3 flex items-center gap-2 font-medium bg-black/10 w-fit px-4 py-2 rounded-full backdrop-blur-sm border border-white/10">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_8px_#34d399]"></span>
                    Tim Logistik & Gudang
                </p>
            </div>
            
            <div class="w-20 h-20 md:w-28 md:h-28 bg-white/10 rounded-full border-4 border-white/20 overflow-hidden backdrop-blur-md p-1 flex-shrink-0 shadow-2xl">
                <img src="{{ $pegawai->foto ? asset('profil_pegawai/' . $pegawai->foto) : 'https://ui-avatars.com/api/?name='.urlencode($pegawai->nama).'&background=fff&color=ea580c&bold=true&size=200' }}" class="w-full h-full rounded-full object-cover" alt="Profile">
            </div>
        </div>
    </div>


    <div class="px-2 md:px-10 lg:px-16 space-y-6 md:space-y-8">
        
        <div class="flex items-center justify-between bg-white p-5 md:p-6 rounded-[1.5rem] shadow-sm border border-slate-100 transition-all hover:shadow-md" x-data="liveClock()" x-init="start()">
            <div>
                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Waktu Server</p>
                <p class="text-sm md:text-base font-bold text-slate-600" x-text="date">Memuat...</p>
            </div>
            <div class="text-right">
                <h3 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tighter tabular-nums" x-text="time">--:--:--</h3>
            </div>
        </div>

        <div class="bg-white p-5 md:p-6 rounded-[1.5rem] shadow-sm border border-slate-100 relative overflow-hidden group transition-all hover:shadow-md">
        <div class="absolute top-0 left-0 w-1.5 h-full {{ in_array($statusAbsen, ['Libur', 'Sakit', 'Izin', 'Cuti']) ? 'bg-red-500' : 'bg-orange-500' }} rounded-l-full"></div>
        
        <div class="flex justify-between items-center pl-2">
            <div>
                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase tracking-widest mb-1.5">Jadwal Anda Hari Ini</p>
                
                @if($jadwalHariIni && $jadwalHariIni->shift)
                    <p class="font-extrabold text-slate-800 text-lg md:text-xl">{{ $jadwalHariIni->shift->nama_shift }}</p>
                    <p class="text-xs md:text-sm text-slate-500 flex items-center gap-1.5 mt-1 font-medium">
                        <svg class="w-4 h-4 {{ in_array($statusAbsen, ['Libur', 'Sakit', 'Izin', 'Cuti']) ? 'text-red-500' : 'text-orange-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ \Carbon\Carbon::parse($jadwalHariIni->shift->jam_masuk)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwalHariIni->shift->jam_pulang)->format('H:i') }} WIB
                    </p>
                @else
                    <p class="font-extrabold text-slate-800 text-lg md:text-xl">Libur / Bebas Tugas</p>
                    <p class="text-xs md:text-sm text-slate-500 flex items-center gap-1.5 mt-1 font-medium">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Tidak ada jadwal terplot hari ini
                    </p>
                @endif
            </div>

            <div class="text-right flex-shrink-0 flex flex-col items-end gap-3">
                @php
                    // Logika Warna Badge Status Dinamis
                    $badgeColor = 'bg-slate-100 text-slate-600 border-slate-200'; // Belum Absen
                    if($statusAbsen == 'Alpha (Sesi Berakhir)') $badgeColor = 'bg-red-50 text-red-600 border-red-200'; // INI TAMBAHANNYA
                    elseif($statusAbsen == 'Libur') $badgeColor = 'bg-red-50 text-red-500 border-red-200';
                    elseif($statusAbsen == 'Sudah Absen Masuk') $badgeColor = 'bg-blue-50 text-blue-600 border-blue-200';
                    elseif($statusAbsen == 'Belum Absen Pulang') $badgeColor = 'bg-fuchsia-50 text-fuchsia-600 border-fuchsia-200';
                    elseif($statusAbsen == 'Selesai Bertugas') $badgeColor = 'bg-emerald-50 text-emerald-600 border-emerald-200';
                    elseif(in_array($statusAbsen, ['Sakit', 'Izin', 'Cuti'])) $badgeColor = 'bg-amber-50 text-amber-600 border-amber-200';
                @endphp
                
                <span class="inline-flex px-3 py-1.5 {{ $badgeColor }} text-[10px] font-extrabold uppercase tracking-wider rounded-lg border">
                    {{ $statusAbsen }}
                </span>
                
                <a href="{{ route('pegawai.jadwal') }}" class="text-[10px] md:text-xs font-bold text-orange-600 hover:text-orange-700 flex items-center gap-1 transition-colors">
                    Lihat Semua Jadwal <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        @if($pesanSantai)
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-start gap-2">
                <svg class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xs font-medium text-slate-500 leading-relaxed">{{ $pesanSantai }}</p>
            </div>
        @endif
    </div>
        </div>

        <div class="pt-2 pb-6" x-data="{ showAllAnnouncements: false }">
            <div class="flex justify-between items-center mb-4 px-1">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    Papan Pengumuman/Pengingat
                </h3>
                
                <a href="{{ url('/pegawai/pengumuman') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors flex items-center gap-1 group">
                    Lihat Penuh 
                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>
            
            @if(isset($announcements) && $announcements->count() > 0)
                <div class="space-y-3">
                    @foreach($announcements as $index => $info)
                        <div class="bg-white p-4 md:p-5 rounded-[1.25rem] shadow-sm border border-slate-100 flex gap-4 transition-all hover:shadow-md"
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
                            <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm md:text-base">{{ $info->judul }}</h4>
                                <p class="text-xs md:text-sm text-slate-500 mt-1 line-clamp-2 leading-relaxed">{{ $info->isi_pesan }}</p>
                                <p class="text-[10px] font-bold text-slate-400 mt-2 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $info->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($announcements->count() > 3)
                <div class="mt-4 flex justify-center">
                    <button @click="showAllAnnouncements = !showAllAnnouncements" class="text-xs font-bold text-slate-500 hover:text-orange-600 transition-colors flex items-center gap-1 bg-white px-4 py-2 rounded-full shadow-sm border border-slate-100">
                        <span x-text="showAllAnnouncements ? 'Tutup Sebagian' : 'Tampilkan Lebih Banyak ({{ $announcements->count() - 3 }})'"></span>
                        <svg class="w-4 h-4 transition-transform duration-300" :class="showAllAnnouncements ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
                @endif
            @else
                <div class="bg-white p-8 rounded-[1.25rem] shadow-sm border border-slate-100 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-600">Belum ada pengumuman</p>
                    <p class="text-xs text-slate-400 mt-1">Informasi terbaru dari admin akan muncul di sini.</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('liveClock', () => ({
            time: '--:--:--',
            date: 'Memuat...',
            start() {
                this.updateClock();
                setInterval(() => this.updateClock(), 1000); 
            },
            updateClock() {
                const now = new Date();
                this.time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                this.date = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            }
        }))
    })
</script>
@endpush