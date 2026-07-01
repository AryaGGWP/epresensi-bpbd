@extends('layouts.pegawai')

@section('title', 'Semua Pengumuman - e-Presensi BPBD')

@section('content')
<div class="py-4 md:py-6 space-y-6 max-w-5xl mx-auto mb-20 md:mb-0">
    <div class="flex items-center gap-3 mb-4 px-2">
        <a href="{{ route('pegawai.dashboard') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-orange-500 transition-colors shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Semua Pengumuman</h2>
    </div>

    <div class="space-y-4 px-2">
        @forelse($announcements as $pengumuman)
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 border border-orange-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800 text-lg">{{ $pengumuman->judul }}</h4>
                        <p class="text-[11px] font-bold text-slate-400 mt-1 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ \Carbon\Carbon::parse($pengumuman->created_at)->locale('id')->translatedFormat('l, d F Y - H:i') }} WIB
                        </p>
                        
                        @if($pengumuman->isi_pesan)
                            <div class="mt-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-wrap">{{ $pengumuman->isi_pesan }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-10 rounded-[2rem] text-center border border-slate-100 shadow-sm">
                <p class="text-slate-500 font-medium">Belum ada pengumuman saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection