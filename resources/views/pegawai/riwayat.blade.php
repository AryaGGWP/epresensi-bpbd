@extends('layouts.pegawai')

@section('title', 'Riwayat Absensi - e-Presensi BPBD')

@section('content')
<div class="py-4 md:py-6 space-y-6 max-w-7xl w-full mx-auto mb-20 md:mb-0">

    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 sticky top-0 z-30">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Riwayat Presensi
            </h2>
            <p class="text-sm text-slate-500 mt-1">Pantau catatan kehadiran Anda setiap bulan.</p>
        </div>
        
        <form action="{{ route('pegawai.riwayat') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <select name="bulan" class="flex-1 md:w-auto bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl px-4 py-2.5 focus:outline-none focus:border-blue-500">
                @foreach(range(1, 12) as $m)
                    <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->locale('id')->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
            <select name="tahun" class="w-24 bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl px-4 py-2.5 focus:outline-none focus:border-blue-500">
                @foreach(range(date('Y')-1, date('Y')+1) as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white p-2.5 rounded-xl shadow-md shadow-blue-500/30 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>
    </div>

    <div class="space-y-4">
        @if(isset($riwayat) && $riwayat->count() > 0)
            @foreach($riwayat as $item)
                @php
                    $isSakitAtauIzin = in_array(strtolower(trim($item->status_kehadiran)), ['sakit', 'izin', 'cuti']);
                @endphp
                
                <div class="bg-white p-5 rounded-[1.5rem] shadow-sm border border-slate-100 flex flex-col md:flex-row gap-5 items-start transition-all hover:shadow-md hover:border-slate-200">
                    
                    <div class="flex md:flex-col items-center gap-3 md:gap-1 w-full md:w-20 shrink-0 pb-4 md:pb-0 border-b md:border-b-0 border-slate-100">
                        <div class="w-12 h-12 md:w-full md:h-16 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col items-center justify-center text-center shadow-inner">
                            <span class="text-xs font-bold text-slate-400 uppercase leading-none">{{ \Carbon\Carbon::parse($item->waktu_absen)->locale('id')->translatedFormat('M') }}</span>
                            <span class="text-xl font-black text-slate-700 leading-none mt-1">{{ \Carbon\Carbon::parse($item->waktu_absen)->format('d') }}</span>
                        </div>
                        <div class="flex-1 md:text-center">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($item->waktu_absen)->locale('id')->translatedFormat('l') }}</span>
                            <p class="md:hidden text-sm font-bold text-slate-700">{{ $item->schedule->shift->nama_shift ?? 'Tanpa Shift' }}</p>
                        </div>
                    </div>

                    <div class="flex-1 w-full grid grid-cols-2 gap-4">
                        <div class="col-span-2 hidden md:block mb-1">
                            <span class="text-xs font-bold px-3 py-1 bg-slate-100 text-slate-600 rounded-lg">{{ $item->schedule->shift->nama_shift ?? 'Tanpa Shift' }}</span>
                        </div>
                        
                        <div class="bg-blue-50/50 p-3 rounded-2xl border border-blue-50 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-blue-400 uppercase tracking-wider">Jam Masuk</p>
                                <p class="text-lg font-black text-blue-900 leading-tight">
                                    {{ $isSakitAtauIzin ? '-' : \Carbon\Carbon::parse($item->waktu_absen)->format('H:i') }}
                                </p>
                            </div>
                        </div>

                        <div class="bg-orange-50/50 p-3 rounded-2xl border border-orange-50 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-orange-400 uppercase tracking-wider">Jam Pulang</p>
                                <p class="text-lg font-black text-orange-900 leading-tight">
                                    {{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-32 flex flex-row md:flex-col items-center md:items-end justify-between md:justify-center border-t md:border-t-0 border-slate-100 pt-4 md:pt-0 shrink-0">
                        @php
                            $st = strtolower(trim($item->status_kehadiran));
                            $bgColor = 'bg-slate-100 text-slate-600';
                            if(str_contains($st, 'tepat')) $bgColor = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                            elseif(str_contains($st, 'telat')) $bgColor = 'bg-red-100 text-red-700 border-red-200';
                            elseif(in_array($st, ['sakit', 'izin', 'cuti'])) $bgColor = 'bg-amber-100 text-amber-700 border-amber-200';
                        @endphp
                        
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest hidden md:block mb-1">Status</p>
                        <span class="px-3 py-1.5 text-xs font-black uppercase tracking-wider rounded-lg border shadow-sm {{ $bgColor }}">
                            {{ $item->status_kehadiran }}
                        </span>
                    </div>
                    
                </div>
            @endforeach
        @else
            <div class="bg-white p-12 rounded-[2rem] shadow-sm border border-slate-100 text-center flex flex-col items-center justify-center">
                <div class="w-24 h-24 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mb-4 border border-slate-100">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-700">Tidak Ada Riwayat</h3>
                <p class="text-sm text-slate-400 mt-1 max-w-sm">Belum ada catatan presensi untuk bulan yang dipilih.</p>
            </div>
        @endif
    </div> <!-- Ini penutup div class="space-y-4" -->

    <!-- PAGINATION TAMBAHAN BIAR RAPI PER 7 HARI -->
    @if(isset($riwayat) && $riwayat->hasPages())
    <div class="mt-6 px-6 py-4 bg-white rounded-[1.5rem] shadow-sm border border-slate-100">
        {{ $riwayat->links('pagination::tailwind') }}
    </div>
    @endif
</div> <!-- Ini penutup div max-w-7xl paling luar -->
@endsection