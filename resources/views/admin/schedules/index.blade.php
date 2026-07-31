@extends('admin.dashboard')

@section('content')
<div class="w-full pb-8">
    
    <form action="{{ route('admin.schedules.store') }}" method="POST" id="form-jadwal">
        @csrf
        <input type="hidden" name="selected_month" value="{{ $selectedMonth }}">
        <input type="hidden" name="selected_year" value="{{ $selectedYear }}">
        
        <div class="mb-6 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Matrix Jadwal Piket</h1>
                <p class="text-sm text-gray-500 mt-1 flex items-center gap-1.5">
                    Kelola plotting piket pegawai bulan:
                    
                    <select id="select-month" class="p-1 border border-gray-300 rounded focus:ring-blue-400 font-bold text-gray-800" onchange="changeMonth()">
                        @foreach($months as $m => $mName)
                            <option value="{{ $m }}" {{ $m == $selectedMonth ? 'selected' : '' }}>{{ $mName }}</option>
                        @endforeach
                    </select>

                    <select id="select-year" class="p-1 border border-gray-300 rounded focus:ring-blue-400 font-bold text-gray-800" onchange="changeMonth()">
                        @php $tahunSekarang = date('Y'); @endphp
                        @for($y = $tahunSekarang - 1; $y <= $tahunSekarang + 2; $y++)
                            <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </p>
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('admin.schedules.cetak', ['month' => $selectedMonth, 'year' => $selectedYear]) }}" target="_blank" class="bg-emerald-500 hover:bg-emerald-600 text-white font-medium py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak
                </a>

                <button type="button" onclick="confirmReset()" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reset
                </button>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Jadwal
                </button>
            </div>
        </div>

        <!-- AREA LEGEND & LIVE SEARCH PEGAWAI -->
        <div class="mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <!-- Legend Shift -->
            <div class="flex flex-wrap gap-3">
                <div class="flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded shadow text-xs font-bold border border-red-700">
                    <span>0 = LIBUR</span>
                </div>
                @foreach($shifts as $index => $shift)
                    @php
                        $bgClass = $index == 0 ? 'bg-[#c6efce] text-[#006100] border-[#006100]' : 'bg-[#ffeb9c] text-[#9c6500] border-[#9c6500]';
                    @endphp
                    <div class="flex items-center gap-2 {{ $bgClass }} px-4 py-2 rounded shadow text-xs font-bold border">
                        <span>{{ $shift->id }} = {{ strtoupper($shift->nama_shift) }} = {{ substr($shift->jam_masuk, 0, 5) }} - {{ substr($shift->jam_pulang, 0, 5) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Input Live Search -->
            <div class="relative w-full md:w-72 shrink-0">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" id="searchInput" onkeyup="searchPegawai()" placeholder="Cari nama pegawai..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm transition-all font-medium text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto overflow-y-auto relative max-h-[75vh]">
            <table class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs border-b">
                    <tr>
                        <th rowspan="2" class="p-4 border-r border-b font-semibold sticky left-0 bg-gray-100 z-20 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] align-middle">
                            Nama Pegawai
                        </th>
                        @for($i = 1; $i <= $daysInMonth; $i++)
                            <th class="p-2 border-r text-center min-w-[50px] border-b">{{ $i }}</th>
                        @endfor
                    </tr>
                    <tr>
                        @for($i = 1; $i <= $daysInMonth; $i++)
                            @php
                                $namaHari = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, $i)->locale('id')->isoFormat('dd');
                                $isWeekend = ($namaHari == 'Mg' || $namaHari == 'Sb') ? 'text-red-500 font-bold bg-red-50' : 'text-gray-500 bg-gray-50';
                            @endphp
                            <th class="p-1 border-r border-b text-center text-[10px] {{ $isWeekend }}">{{ $namaHari }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawais as $pegawai)
                    <tr class="border-b hover:bg-gray-50 transition">
                        
                        <td class="p-4 border-r sticky left-0 bg-white z-10 font-medium text-gray-800 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)]">
                            {{ $pegawai->nama }}
                        </td>
                        
                        @for($i = 1; $i <= $daysInMonth; $i++)
                            @php
                                $pegawaiSchedules = $existingSchedules->get($pegawai->id);
                                $daySchedule = $pegawaiSchedules ? $pegawaiSchedules->firstWhere('tanggal', \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, $i)->format('Y-m-d')) : null;
                                
                                $selectedValue = '';
                                if($daySchedule) {
                                    $selectedValue = $daySchedule->status_kehadiran === 'Libur' ? 'L' : $daySchedule->shift_id;
                                }

                                $isWeekendCol = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, $i)->isWeekend() ? 'bg-red-50/30' : '';
                            @endphp

                            <td class="p-0 border-r text-center align-middle transition-colors {{ $isWeekendCol }}">
                                <select name="shift[{{ $pegawai->id }}][{{ $i }}]" onchange="updateColor(this)" class="w-full h-full p-3 text-xs border-none bg-transparent cursor-pointer focus:ring-2 focus:ring-blue-400 text-center appearance-none font-bold matrix-dropdown">
                                    <option value="" class="text-gray-400 bg-white">-</option>
                                    
                                    @foreach($shifts as $shift)
                                        <option value="{{ $shift->id }}" class="bg-white text-black" @selected($selectedValue == $shift->id)>{{ $shift->id }}</option>
                                    @endforeach
                                    
                                    <option value="L" class="bg-white text-black" @selected($selectedValue == 'L')>0</option>
                                </select>
                            </td>
                        @endfor
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($pegawais->hasPages())
        <div class="mt-2 px-6 py-1 bg-white rounded-xl shadow-sm border border-gray-200">
            {{ $pegawais->links('pagination::tailwind') }}
        </div>
        @endif

    </form>

    <form id="form-reset" action="{{ route('admin.schedules.reset') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="month" value="{{ $selectedMonth }}">
        <input type="hidden" name="year" value="{{ $selectedYear }}">
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            timer: 2500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif

    function changeMonth() {
        const selectedMonth = document.getElementById('select-month').value;
        const selectedYear = document.getElementById('select-year').value;
        window.location.href = `{{ route('admin.schedules.index') }}?month=${selectedMonth}&year=${selectedYear}`;
    }

    function updateColor(selectElement) {
        selectElement.classList.remove('bg-[#c6efce]', 'text-[#006100]', 'bg-[#ffeb9c]', 'text-[#9c6500]', 'bg-red-600', 'text-white', 'bg-transparent');
        
        if (selectElement.value === "1") {
            selectElement.classList.add('bg-[#c6efce]', 'text-[#006100]'); 
        } else if (selectElement.value === "2") {
            selectElement.classList.add('bg-[#ffeb9c]', 'text-[#9c6500]'); 
        } else if (selectElement.value === "L") {
            selectElement.classList.add('bg-red-600', 'text-white'); 
        } else {
            selectElement.classList.add('bg-transparent'); 
        }
    }

    function initializeMatrix() {
        const dropdowns = document.querySelectorAll('.matrix-dropdown');
        dropdowns.forEach(dropdown => {
            if (dropdown.value !== "") {
                updateColor(dropdown);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', initializeMatrix);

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

    // KONFIRMASI SIMPAN
    document.getElementById('form-jadwal').addEventListener('submit', function(event) {
        event.preventDefault(); 
        const monthName = document.getElementById('select-month').options[document.getElementById('select-month').selectedIndex].text;
        const yearName = document.getElementById('select-year').options[document.getElementById('select-year').selectedIndex].text;
        
        Swal.fire({
            title: 'Simpan Jadwal?',
            html: `Anda yakin ingin menyimpan jadwal presensi BPBD untuk bulan <b>${monthName} ${yearName}</b>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            backdrop: `rgba(0,0,123,0.4)`
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    });

    // KONFIRMASI RESET
    function confirmReset() {
        const monthName = document.getElementById('select-month').options[document.getElementById('select-month').selectedIndex].text;
        const yearName = document.getElementById('select-year').options[document.getElementById('select-year').selectedIndex].text;
        
        Swal.fire({
            title: 'KOSONGKAN JADWAL?',
            html: `Anda yakin ingin menghapus <b>SELURUH</b> jadwal BPBD di bulan <b>${monthName} ${yearName}</b>?<br><br><span class="text-red-500 font-bold">Aksi ini tidak dapat dibatalkan!</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Kosongkan!',
            cancelButtonText: 'Batal',
            backdrop: `rgba(0,0,0,0.6)`
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-reset').submit();
            }
        });
    }
</script>
@endsection