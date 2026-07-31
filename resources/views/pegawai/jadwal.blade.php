@extends('layouts.pegawai')

@section('title', 'Jadwal Presensi - e-Presensi BPBD')

@section('content')
<div class="py-4 md:py-6 space-y-6">

    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Matrix Jadwal Piket</h2>
            <p class="text-sm text-slate-500 mt-1">Lihat pembagian jadwal piket bulan ini.</p>
        </div>
        
        <form action="{{ route('pegawai.jadwal') }}" method="GET" class="flex items-center gap-3">
            <select name="bulan" class="bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl px-4 py-2.5 focus:outline-none focus:border-orange-500">
                @foreach(range(1, 12) as $m)
                    <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->locale('id')->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
            <select name="tahun" class="bg-slate-50 border border-slate-200 text-slate-700 font-bold rounded-xl px-4 py-2.5 focus:outline-none focus:border-orange-500">
                @foreach(range(date('Y')-1, date('Y')+1) as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl px-5 py-2.5 shadow-md shadow-orange-500/30 transition-colors">
                Cari
            </button>
        </form>
    </div>

    <!-- AREA LEGEND & LIVE SEARCH -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <!-- Legend Shift -->
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 bg-red-600 text-white px-4 py-1.5 rounded-lg text-xs font-black shadow-sm">
                0 = LIBUR
            </div>
            <div class="flex items-center gap-2 bg-emerald-100 text-emerald-700 border border-emerald-200 px-4 py-1.5 rounded-lg text-xs font-black shadow-sm">
                1 = SHIFT 1 = 07:30 - 16:00
            </div>
            <div class="flex items-center gap-2 bg-amber-100 text-amber-700 border border-amber-200 px-4 py-1.5 rounded-lg text-xs font-black shadow-sm">
                2 = SHIFT 2 = 14:00 - 22:30
            </div>
        </div>

        <!-- Input Live Search -->
        <div class="relative w-full md:w-72 shrink-0">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" id="searchInput" onkeyup="searchPegawai()" placeholder="Cari nama rekan tim..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 shadow-sm text-sm transition-all font-bold text-slate-700 placeholder-slate-400">
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500">
                    <tr>
                        <th class="py-4 px-6 font-bold uppercase tracking-wider text-xs whitespace-nowrap sticky left-0 bg-slate-50 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.02)]">
                            NAMA PEGAWAI
                        </th>
                        @for($i = 1; $i <= $hariDalamBulan; $i++)
                            @php
                                $dateObj = \Carbon\Carbon::createFromDate($tahun, $bulan, $i);
                                $isWeekend = $dateObj->isWeekend();
                            @endphp
                            <th class="py-2 px-2 text-center min-w-[45px]">
                                <div class="text-[14px] font-black {{ $isWeekend ? 'text-red-500' : 'text-slate-700' }}">{{ $i }}</div>
                                <div class="text-[9px] font-bold uppercase {{ $isWeekend ? 'text-red-400' : 'text-slate-400' }}">{{ $dateObj->locale('id')->translatedFormat('D') }}</div>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($pegawais as $p)
                        <tr class="hover:bg-slate-50/50 transition-colors {{ $p->id == $pegawai->id ? 'bg-orange-50/50' : '' }}">
                            <td class="py-3 px-6 font-bold text-slate-700 whitespace-nowrap sticky left-0 shadow-[2px_0_5px_rgba(0,0,0,0.02)] {{ $p->id == $pegawai->id ? 'bg-orange-50' : 'bg-white' }} flex items-center gap-2">
                                @if($p->id == $pegawai->id)
                                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                                @endif
                                {{ $p->nama }}
                            </td>
                            @for($i = 1; $i <= $hariDalamBulan; $i++)
                                @php
                                    $shift = $matrix[$p->id][$i] ?? null;
                                @endphp
                                <td class="py-3 px-1 text-center">
                                    @if(isset($matrix[$p->id][$i]))
                                        @if($shift == 0)
                                            <div class="w-10 h-8 mx-auto bg-red-600 text-white flex items-center justify-center font-black rounded-md shadow-sm">0</div>
                                        @elseif($shift == 1)
                                            <div class="w-10 h-8 mx-auto bg-emerald-100 text-emerald-700 flex items-center justify-center font-black rounded-md border border-emerald-200">1</div>
                                        @elseif($shift == 2)
                                            <div class="w-10 h-8 mx-auto bg-amber-100 text-amber-700 flex items-center justify-center font-black rounded-md border border-amber-200">2</div>
                                        @else
                                            <div class="w-10 h-8 mx-auto bg-slate-100 text-slate-500 flex items-center justify-center font-bold rounded-md">{{ $shift }}</div>
                                        @endif
                                    @else
                                        <div class="w-10 h-8 mx-auto text-slate-300 flex items-center justify-center font-bold">-</div>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- PAGINATION TAMBAHAN BIAR JARI PEGAWAI GAK KERITING -->
    @if($pegawais->hasPages())
    <div class="mt-4 px-6 py-4 bg-white rounded-xl shadow-sm border border-slate-100">
        {{ $pegawais->links('pagination::tailwind') }}
    </div>
    @endif

</div>

@push('styles')
<style>
    .custom-scrollbar::-webkit-scrollbar { height: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
@endpush

@push('scripts')
<script>
    // FUNGSI LIVE SEARCH PEGAWAI
    function searchPegawai() {
        const input = document.getElementById("searchInput");
        const filter = input.value.toLowerCase();
        const tbody = document.querySelector("table tbody");
        const rows = tbody.getElementsByTagName("tr");

        for (let i = 0; i < rows.length; i++) {
            // Targetkan kolom pertama (index 0) yang berisi Nama Pegawai
            const nameColumn = rows[i].getElementsByTagName("td")[0];
            if (nameColumn) {
                const nameText = nameColumn.textContent || nameColumn.innerText;
                // Sembunyikan baris jika nama tidak cocok dengan input pencarian
                if (nameText.toLowerCase().indexOf(filter) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }
    }
</script>
@endpush
@endsection