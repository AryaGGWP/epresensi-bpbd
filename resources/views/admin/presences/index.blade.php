@extends('admin.dashboard')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen relative">
    
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Monitor Presensi Harian</h1>
                <p class="text-slate-500 mt-1 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Data Presensi Tanggal:
                </p>
            </div>
            
            <form method="GET" action="{{ route('admin.presences.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
                
                <!-- INPUT SEARCH BARU -->
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama / NIK..." class="pl-10 pr-4 py-2.5 w-full bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none font-medium text-slate-700 shadow-sm transition-all">
                </div>

                <!-- DATE INPUT LU -->
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="w-full sm:w-auto px-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none font-medium text-slate-700 shadow-sm cursor-pointer">
                
                <!-- TOMBOL FILTER -->
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-all shadow-lg shadow-blue-600/20">
                    Filter
                </button>

                <!-- TOMBOL CLEAR (Nongol kalau lagi nyari) -->
                @if(request('search'))
                    <a href="{{ route('admin.presences.index', ['tanggal' => $tanggal]) }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-semibold transition-all">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div><p class="text-sm font-semibold text-slate-500">Hadir</p><p class="text-2xl font-bold text-slate-800">{{ $stats['hadir'] }}</p></div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div><p class="text-sm font-semibold text-slate-500">Telat</p><p class="text-2xl font-bold text-slate-800">{{ $stats['telat'] }}</p></div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div><p class="text-sm font-semibold text-slate-500">Izin/Sakit/Alpa</p><p class="text-2xl font-bold text-slate-800">{{ $stats['izin_sakit_alpa'] }}</p></div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                </div>
                <div><p class="text-sm font-semibold text-slate-500">Belum Absen</p><p class="text-2xl font-bold text-slate-800">{{ $stats['belum_absen'] }}</p></div>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl shadow-xl shadow-slate-200/40 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 uppercase text-xs font-bold text-slate-500">
                            <th class="px-6 py-4 tracking-wider">Pegawai</th>
                            <th class="px-6 py-4 tracking-wider">Shift</th>
                            <th class="px-6 py-4 tracking-wider text-center">Jam Masuk</th>
                            <th class="px-6 py-4 tracking-wider text-center">Jam Pulang</th>
                            <th class="px-6 py-4 tracking-wider text-center">Status</th>
                            <th class="px-6 py-4 tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                         <tbody class="divide-y divide-slate-100">
                    @forelse($schedules as $schedule)
                    @php
                        $isLibur = is_null($schedule->shift_id) || $schedule->status_kehadiran === 'Libur';
                        $presence = $schedule->presence;
                        $statusAbsen = 'Belum Absen';

                        if ($isLibur) {
                            $statusAbsen = 'Libur';
                        } elseif ($presence) {
                            $statusAbsen = $presence->status_kehadiran;
                        } else {
                            // Logika Sinkronisasi Admin & Pegawai
                            $jamPulangShift = \Carbon\Carbon::parse($schedule->tanggal . ' ' . ($schedule->shift->jam_pulang ?? '17:00:00'));
                            
                            if (\Carbon\Carbon::parse($schedule->tanggal)->isBefore(today())) {
                                $statusAbsen = 'Alpa';
                            } elseif (isset($isHariIni) && $isHariIni && isset($waktuSekarang) && $waktuSekarang->greaterThan($jamPulangShift)) {
                                $statusAbsen = 'Alpa'; // Sesi berakhir
                            }
                        }

                        $hideJam = in_array($statusAbsen, ['Sakit', 'Izin', 'Cuti', 'Alpa', 'Libur']);
                    @endphp

                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">{{ $schedule->pegawai->nama }}</div>
                            <div class="text-xs text-slate-500">NIK: {{ $schedule->pegawai->nik }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($isLibur)
                                <span class="inline-flex px-3 py-1 bg-red-50 text-red-600 rounded-full font-bold text-xs">Libur</span>
                            @else
                                <span class="inline-flex px-3 py-1 bg-slate-100 text-slate-700 rounded-full font-bold text-xs">{{ $schedule->shift->nama_shift ?? '-' }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if(!$hideJam && $presence && $presence->waktu_absen)
                                <div class="font-bold text-slate-800">{{ substr($presence->waktu_absen, 11, 5) }}</div>
                                @php
                                    $subStatusClass = $presence->status_kehadiran === 'Telat' ? 'text-amber-500' : 'text-emerald-500';
                                    $subStatusText = $presence->status_kehadiran === 'Telat' ? 'Telat' : 'Tepat Waktu';
                                @endphp
                                <div class="text-[10px] {{ $subStatusClass }} font-semibold">{{ $subStatusText }}</div>
                            @else
                                <div class="font-bold text-slate-400">-</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                        @if(!$hideJam && $presence && $presence->jam_pulang)
                            <!-- Jam ditebelin warnanya -->
                            <div class="font-bold text-slate-800">{{ substr($presence->jam_pulang, 11, 5) }}</div>
                            
                            @php
                                // Ambil waktu dari database pegawai (format HH:MM:SS)
                                $waktuPulangPegawai = substr($presence->jam_pulang, 11, 8); 
                                // Ambil jam pulang standar dari tabel shift lu
                                $jadwalPulang = $schedule->shift->jam_pulang ?? '17:00:00'; 
                                $tolPulang = (int) ($schedule->shift->toleransi_pulang_cepat ?? 0);
                                
                                // Kalkulasi batas aman pakai H:i:s
                                $batasAman = \Carbon\Carbon::parse($jadwalPulang)->subMinutes($tolPulang)->format('H:i:s');

                                // Logika fix
                                $isPulangCepat = $waktuPulangPegawai < $batasAman;
                                $pulangClass = $isPulangCepat ? 'text-red-500' : 'text-emerald-500';
                                $pulangText = $isPulangCepat ? 'Pulang Cepat' : 'Tepat Waktu';
                            @endphp
                            
                            <!-- Munculin status pulangnya di bawah jam -->
                            <div class="text-[10px] {{ $pulangClass }} font-semibold">{{ $pulangText }}</div>
                        @else
                            <div class="font-bold text-slate-400">-</div>
                        @endif
                    </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $badgeClass = match($statusAbsen) {
                                    'Hadir', 'Tepat Waktu' => 'bg-emerald-100 text-emerald-700',
                                    'Telat' => 'bg-amber-100 text-amber-700',
                                    'Sakit', 'Izin', 'Cuti' => 'bg-blue-100 text-blue-700',
                                    'Alpa' => 'bg-red-100 text-red-700',
                                    'Libur' => 'bg-slate-100 text-slate-500',
                                    'Belum Absen' => 'bg-slate-100 text-slate-500',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            @endphp
                            <span class="inline-flex px-3 py-1 {{ $badgeClass }} rounded-full font-bold text-xs">{{ $statusAbsen }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if($presence && !in_array($statusAbsen, ['Sakit', 'Izin', 'Cuti', 'Alpa', 'Libur']))
                                    <button onclick="lihatDetail({{ $presence->id }})" class="px-3 py-1.5 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors border border-slate-200 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Detail
                                    </button>
                                @endif
                                
                                @if(!$isLibur)
                                    <button onclick="ubahStatusManual({{ $schedule->id }}, '{{ $schedule->pegawai->nama }}', '{{ $schedule->pegawai->nik }}')" class="px-3 py-1.5 text-xs font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Ubah
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="font-medium">Jadwal untuk tanggal {{ $tanggal }} belum digenerate atau kosong.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                </table>
            </div>

            <!-- PAGINATION TAMBAHAN BIAR RAPI -->
            @if($schedules->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-white">
                {{ $schedules->links('pagination::tailwind') }}
            </div>
            @endif

        </div>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <div class="bg-white w-full max-w-4xl max-h-[90vh] rounded-[2rem] shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform duration-300" id="detailModalContent">
        <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Audit Trail Presensi
                </h3>
                <p class="text-sm text-slate-500 mt-1" id="mdl-nama">Loading...</p>
            </div>
            <button onclick="tutupModal()" class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="p-8 overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                <div class="md:col-span-2 flex flex-col gap-4">
                    <!-- Selfie Masuk -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Selfie Masuk</h4>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" id="mdl-status-masuk">Loading...</span>
                        </div>
                        <div class="bg-slate-100 rounded-xl overflow-hidden border-2 border-slate-50 relative aspect-[4/3] shadow-inner">
                            <img id="mdl-foto-masuk" src="" alt="Selfie Masuk" class="w-full h-full object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-3 pt-8">
                                <p class="text-white font-bold text-xs" id="mdl-waktu-masuk"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Selfie Pulang -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Selfie Pulang</h4>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" id="mdl-status-pulang">Loading...</span>
                        </div>
                        <div class="bg-slate-100 rounded-xl overflow-hidden border-2 border-slate-50 relative aspect-[4/3] shadow-inner">
                            <img id="mdl-foto-pulang" src="" alt="Selfie Pulang" class="w-full h-full object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-3 pt-8">
                                <p class="text-white font-bold text-xs" id="mdl-waktu-pulang"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-3 flex flex-col gap-6">
                    <div>
                        <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3">Titik Lokasi (GPS)</h4>
                        <div id="mapArea" class="h-48 w-full bg-slate-200 rounded-2xl border border-slate-200 overflow-hidden relative z-10"></div>
                        <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Koordinat: <span id="mdl-koordinat" class="font-mono font-medium"></span>
                        </p>
                    </div>

                    <div class="bg-blue-50/50 rounded-2xl p-5 border border-blue-100">
                        <h4 class="text-sm font-bold text-blue-900 uppercase tracking-wider mb-4">Meta Data (Anti-Fraud)</h4>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between border-b border-blue-100/50 pb-2">
                                <span class="text-blue-700 font-medium">IP Address</span>
                                <span class="font-mono font-bold text-slate-800" id="mdl-ip"></span>
                            </div>
                            <div class="flex justify-between pb-2">
                                <span class="text-blue-700 font-medium">Perangkat / Device</span>
                                <span class="font-bold text-slate-800 text-right" id="mdl-device"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    function ubahStatusManual(id, namaPegawai, nikPegawai) {
        Swal.fire({
            title: 'Ubah Status Presensi Manual',
            html: `Ubah status kehadiran untuk:<br><b>${namaPegawai}</b><br><span class="text-xs text-slate-500">NIK: ${nikPegawai}</span>`,
            icon: 'warning',
            input: 'select',
            inputOptions: {
                'Masuk': 'Masuk (Maafkan Keterlambatan)',
                'Sakit': 'Sakit (Dengan Keterangan)',
                'Izin': 'Izin / Cuti',
                'Alpa': 'Alpa (Tolak Absen / Fraud)'
            },
            inputPlaceholder: 'Pilih Sakit atau Izin...',
            showCancelButton: true,
            confirmButtonColor: '#2563eb', 
            cancelButtonColor: '#94a3b8',  
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold' },
            preConfirm: (newStatus) => {
                if (!newStatus) {
                    Swal.showValidationMessage('Status baru harus dipilih!')
                }
                return newStatus;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, customClass: { popup: 'rounded-2xl' }, didOpen: () => Swal.showLoading() });

                // INI YANG GUE UBAH: Nambahin Accept Header & Error Handling Kuat
                fetch(`{{ route('admin.presences.update-status') }}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json', // WAJIB ADA BIAR ERROR LARAVEL KEBACA
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ schedule_id: id, status_kehadiran: result.value })
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        // Nangkep error validasi dari Laravel
                        let errorMsg = data.message || 'Gagal dari server';
                        if (data.errors) {
                            errorMsg = Object.values(data.errors).flat().join(', ');
                        }
                        throw new Error(errorMsg);
                    }
                    return data;
                })
                .then(data => {
                    Swal.close(); 
                    if(data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl' }
                        }).then(() => {
                            window.location.reload(); 
                        });
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                })
                .catch(error => {
                    Swal.close();
                    console.error('Error Detail:', error);
                    // Munculin pesan error aslinya di UI
                    Swal.fire({
                        title: 'Ups, Error!', 
                        text: error.message, 
                        icon: 'error',
                        customClass: { popup: 'rounded-2xl' }
                    });
                });
            }
        })
    }

    let map = null; 
    let marker = null;

    function lihatDetail(id) {
        // Munculin loading SweetAlert
        Swal.fire({ title: 'Memuat data...', allowOutsideClick: false, customClass: { popup: 'rounded-2xl' }, didOpen: () => Swal.showLoading() });

        fetch(`/presences/${id}/detail`)
            .then(res => res.json())
            .then(response => {
                Swal.close();
                
                if(response.success) {
                    const data = response.data;
                    
                    // Buat ngintip data dari server di tab Console
                    console.log("Data dari Server:", data); 
                    
                    // --- SET NAMA & SHIFT ---
                    document.getElementById('mdl-nama').innerText = `${data.nama} (NIK: ${data.nik}) - ${data.shift}`;
                    
                    // --- 1. TAMPILIN FOTO MASUK ---
                    let rawMasuk = data.image_path || data.foto_masuk || '';
                    if (rawMasuk && rawMasuk !== '-' && (rawMasuk.includes('.png') || rawMasuk.includes('.jpg') || rawMasuk.includes('.jpeg')) && !rawMasuk.includes('ui-avatars')) {
                        let namaFileMasuk = rawMasuk.split('/').pop();
                        document.getElementById('mdl-foto-masuk').src = '/presensi_pegawai/' + namaFileMasuk;
                    } else {
                        document.getElementById('mdl-foto-masuk').src = 'https://ui-avatars.com/api/?name=NP&background=f1f5f9&color=94a3b8&size=512&font-size=0.4&bold=true';
                    }

                    // Teks Waktu & Status Masuk
                    document.getElementById('mdl-waktu-masuk').innerText = data.waktu_absen ? data.waktu_absen : 'Belum Absen Masuk';
                    let statusMasuk = data.status_masuk || 'Belum Absen';
                    document.getElementById('mdl-status-masuk').innerText = statusMasuk;

                    // Pewarnaan Status Masuk
                    let colorMasuk = 'bg-slate-100 text-slate-600'; // Default Abu-abu
                    if (statusMasuk === 'Tepat Waktu' || statusMasuk === 'Hadir') colorMasuk = 'bg-emerald-100 text-emerald-600'; // Ijo
                    else if (statusMasuk === 'Telat') colorMasuk = 'bg-amber-100 text-amber-600'; // Oren
                    else if (['Sakit', 'Izin', 'Cuti'].includes(statusMasuk)) colorMasuk = 'bg-blue-100 text-blue-600'; // Biru
                    else if (statusMasuk === 'Alpa') colorMasuk = 'bg-red-100 text-red-600'; // Merah
                    document.getElementById('mdl-status-masuk').className = `text-[10px] font-bold px-2 py-0.5 rounded-full ${colorMasuk}`;


                    // --- 2. TAMPILIN FOTO PULANG ---
                    let rawPulang = data.foto_pulang || '';
                    if (rawPulang && rawPulang !== '-' && (rawPulang.includes('.png') || rawPulang.includes('.jpg') || rawPulang.includes('.jpeg')) && !rawPulang.includes('ui-avatars')) {
                        let namaFilePulang = rawPulang.split('/').pop();
                        document.getElementById('mdl-foto-pulang').src = '/presensi_pegawai/' + namaFilePulang;
                    } else {
                        document.getElementById('mdl-foto-pulang').src = 'https://ui-avatars.com/api/?name=BP&background=fee2e2&color=ef4444&size=512&font-size=0.4&bold=true';
                    }

                    // Teks Waktu & Status Pulang
                    document.getElementById('mdl-waktu-pulang').innerText = data.jam_pulang ? data.jam_pulang : 'Belum Absen Pulang';
                    let statusPulang = data.status_pulang || 'Belum Absen Pulang';
                    document.getElementById('mdl-status-pulang').innerText = statusPulang;

                    // Pewarnaan Status Pulang
                    let colorPulang = 'bg-slate-100 text-slate-600'; // Default Abu-abu (Belum Absen)
                    if (statusPulang === 'Tepat Waktu') colorPulang = 'bg-emerald-100 text-emerald-600'; // Ijo
                    else if (statusPulang === 'Pulang Cepat') colorPulang = 'bg-red-100 text-red-600'; // Merah
                    document.getElementById('mdl-status-pulang').className = `text-[10px] font-bold px-2 py-0.5 rounded-full ${colorPulang}`;

                    // --- 3. TAMPILIN META DATA & GPS ---
                    document.getElementById('mdl-ip').innerText = data.ip_address || 'Tidak Terdeteksi';
                    document.getElementById('mdl-device').innerText = data.user_agent || data.device_info || 'Tidak Terdeteksi';
                    
                    const lat = parseFloat(data.lat_absen || data.lat) || 0; 
                    const lng = parseFloat(data.lng_absen || data.lng) || 0;
                    document.getElementById('mdl-koordinat').innerText = `${lat}, ${lng}`;

                    // --- 4. BUKA MODAL & RENDER PETA ---
                    const modal = document.getElementById('detailModal');
                    const modalContent = document.getElementById('detailModalContent');
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    
                    setTimeout(() => {
                        modal.classList.remove('opacity-0');
                        modalContent.classList.remove('scale-95');
                    }, 10);

                    setTimeout(() => {
                        if (map !== null) {
                            map.remove();
                        }
                        
                        map = L.map('mapArea').setView([lat, lng], 17);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap'
                        }).addTo(map);

                        marker = L.marker([lat, lng]).addTo(map)
                            .bindPopup(`<b>Lokasi Absen</b><br>${data.nama}`)
                            .openPopup();
                            
                    }, 300);

                } else {
                    Swal.fire('Gagal!', 'Data presensi tidak ditemukan.', 'error');
                }
            })
            .catch(err => {
                Swal.close();
                console.error(err);
                Swal.fire('Error!', 'Gagal mengambil detail presensi dari server.', 'error');
            });
    }

    function tutupModal() {
        const modal = document.getElementById('detailModal');
        const modalContent = document.getElementById('detailModalContent');
        
        modal.classList.add('opacity-0');
        modalContent.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>
@endsection