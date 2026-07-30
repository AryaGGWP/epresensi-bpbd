@extends('admin.dashboard')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    @media print {
        /* Bikin kertas lanskap & margin tipis biar tabel lebar muat */
        @page { size: landscape; margin: 5mm; }
        
        /* Trik Dewa: Sembunyikan semua elemen, lalu munculin area cetak aja */
        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible; }
        #area-cetak { 
            position: absolute; 
            left: 0; 
            top: 0; 
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
        
        /* Sembunyikan elemen non-laporan */
        .no-print, aside, header, nav, .sidebar { display: none !important; }
        
        /* Bunuh scrollbar nyamping biar gak ikut keprint */
        * { overflow: visible !important; }

        .print-table { width: 100% !important; border-collapse: collapse; }
        .print-table th, .print-table td { border: 1px solid #cbd5e1 !important; padding: 4px !important; }
        
        /* Paksa background warna tetep nyala pas diprint */
        .bg-emerald-100\/50 { background-color: rgba(209, 250, 229, 0.5) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .bg-amber-100\/50 { background-color: rgba(254, 243, 199, 0.5) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .bg-blue-100\/50 { background-color: rgba(219, 234, 254, 0.5) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .bg-red-100\/50 { background-color: rgba(254, 226, 226, 0.5) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .bg-slate-200 { background-color: #e2e8f0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>

<div class="p-6">
    <div class="no-print max-w-7xl mx-auto mb-6 bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Bulanan</h1>
            <p class="text-slate-500">Filter bulan dan pilih penandatangan</p>
        </div>
        
        <form method="GET" action="{{ route('admin.presences.rekap') }}" class="flex flex-wrap items-center gap-3">
            <input type="month" name="bulan_tahun" value="{{ $tahun }}-{{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}" class="px-4 py-2 border rounded-xl outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.bulan.value=this.value.split('-')[1]; this.form.tahun.value=this.value.split('-')[0]">
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors">Filter</button>
            
            <div class="flex items-center gap-2">
                <select id="select-pejabat" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-emerald-500" onchange="updateTTD()">
                    <option value="" disabled selected>Pilih Penandatangan...</option>
                    @foreach($pejabats as $pejabat)
                        <option value="{{ $pejabat->id }}" data-nama="{{ $pejabat->nama }}" data-jabatan="{{ $pejabat->jabatan }}" data-nip="{{ $pejabat->nip }}">
                            {{ $pejabat->nama }} ({{ $pejabat->jabatan }})
                        </option>
                    @endforeach
                </select>
                
                <button type="button" onclick="document.getElementById('modalPejabat').classList.remove('hidden')" class="w-10 h-10 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center transition-colors" title="Tambah Penandatangan">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </button>

                <button type="button" id="btn-hapus-pejabat" onclick="konfirmasiHapus()" class="hidden w-10 h-10 bg-red-100 hover:bg-red-200 text-red-600 rounded-xl flex items-center justify-center transition-colors" title="Hapus Penandatangan">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>

            <button type="button" onclick="printRekap()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak PDF
            </button>
        </form>
    </div>

    <form id="form-hapus-rahasia" method="POST" action="" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <div id="area-cetak" class="max-w-[100%] mx-auto bg-white p-6 shadow-sm border border-slate-200 overflow-x-auto rounded-xl">
        <div class="text-center mb-6 min-w-[800px]">
            <h2 class="text-xl font-bold uppercase tracking-wider">REKAPITULASI PRESENSI PEGAWAI BPBD</h2>
            <p class="font-medium text-slate-600">PERIODE: {{ strtoupper(\Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F')) }} {{ $tahun }}</p>
        </div>

        @if($schedules->isEmpty())
            <div class="py-16 text-center border-t border-slate-100 min-w-[800px]">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-700">Belum Ada Data Presensi</h3>
                <p class="text-slate-500 mt-1">Jadwal shift untuk periode ini belum dibuat atau belum ada data masuk sama sekali.</p>
            </div>
        @else
            <table class="print-table w-full text-center text-[10px] border-collapse border border-slate-300 min-w-[800px]">
                <thead>
                    <tr class="bg-slate-100">
                        <th class="border border-slate-300 py-2 px-1 w-32 align-middle" rowspan="2">NAMA PEGAWAI</th>
                        <th class="border border-slate-300 py-1" colspan="{{ $jumlahHari }}">TANGGAL</th>
                        <th class="border border-slate-300 py-1 px-1" colspan="4">TOTAL</th>
                    </tr>
                    <tr class="bg-slate-50">
                        @for($i = 1; $i <= $jumlahHari; $i++)
                            <th class="border border-slate-300 py-1 px-0.5 w-8">{{ $i }}</th>
                        @endfor
                        <th class="border border-slate-300 py-1 px-1 text-emerald-600 w-6">H</th>
                        <th class="border border-slate-300 py-1 px-1 text-amber-500 w-6">T</th>
                        <th class="border border-slate-300 py-1 px-1 text-blue-600 w-6">S/I</th>
                        <th class="border border-slate-300 py-1 px-1 text-red-600 w-6">A</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawais as $pegawai)
                        @php
                            $jadwalPegawai = $schedules->get($pegawai->id, collect());
                            $rekapStats = ['hadir' => 0, 'telat' => 0, 'izin_sakit' => 0, 'alpa' => 0];
                        @endphp
                        <tr>
                            <td class="border border-slate-300 py-2 px-2 text-left font-bold text-[10px] whitespace-normal break-words leading-tight" style="max-width: 140px; word-wrap: break-word;">
                                {{ $pegawai->nama }}
                            </td>
                            
                            @for($hari = 1; $hari <= $jumlahHari; $hari++)
                                @php
                                    $tanggalLoop = \Carbon\Carbon::createFromDate($tahun, $bulan, $hari)->format('Y-m-d');
                                    $hariIni = today()->format('Y-m-d');
                                    $jadwalHariIni = $jadwalPegawai->firstWhere('tanggal', $tanggalLoop);
                                    
                                    $teksMasuk = '-';
                                    $teksPulang = '-';
                                    $bgClass = ''; 
                                    $teksSatuBaris = null; 
                                    $presence = null; // <-- INI OBAT ANTI ERROR 500-NYA

                                    if ($jadwalHariIni) {
                                        $isLibur = is_null($jadwalHariIni->shift_id) || $jadwalHariIni->status_kehadiran === 'Libur';
                                        
                                        if ($isLibur) {
                                            $bgClass = 'bg-slate-200'; 
                                            $teksSatuBaris = 'L'; 
                                        } else {
                                            $presence = $jadwalHariIni->presence;

                                            if ($presence) {
                                                $teksMasuk = substr($presence->waktu_absen, 11, 5);
                                                $teksPulang = $presence->jam_pulang ? substr($presence->jam_pulang, 11, 5) : '-';
                                                
                                                $waktuPulangPegawai = $presence->jam_pulang ? substr($presence->jam_pulang, 11, 8) : null;
                                                $jadwalPulang = $jadwalHariIni->shift->jam_pulang ?? '17:00:00';
                                                $isPulangCepat = $waktuPulangPegawai && ($waktuPulangPegawai < $jadwalPulang);
                                                
                                                if (in_array($presence->status_kehadiran, ['Sakit', 'Izin', 'Cuti'])) {
                                                    $bgClass = 'bg-blue-100/50 text-blue-700';
                                                    $teksSatuBaris = substr($presence->status_kehadiran, 0, 1); 
                                                    $rekapStats['izin_sakit']++;
                                                } elseif ($presence->status_kehadiran === 'Alpa') {
                                                    $bgClass = 'bg-red-100/50 text-red-600';
                                                    $teksSatuBaris = 'A'; 
                                                    $rekapStats['alpa']++;
                                                } else {
                                                    if ($isPulangCepat) {
                                                        $teksPulang = '<span class="text-red-500 font-bold">' . $teksPulang . '</span>';
                                                    }

                                                    if ($presence->status_kehadiran === 'Telat') {
                                                        $bgClass = 'bg-amber-100/50';
                                                        $rekapStats['telat']++;
                                                    } else {
                                                        $bgClass = 'bg-emerald-100/50';
                                                        $rekapStats['hadir']++;
                                                    }
                                                }
                                            } else {
                                                if ($tanggalLoop < $hariIni) {
                                                    $bgClass = 'bg-red-100/50 text-red-600';
                                                    $teksSatuBaris = 'A';
                                                    $rekapStats['alpa']++;
                                                } 
                                            }
                                        }
                                    } else {
                                         $bgClass = 'bg-slate-50';
                                    }
                                @endphp
                                
                                <td class="border border-slate-300 px-0.5 py-1 {{ $bgClass }} leading-tight align-middle text-center">
                                    @if($teksSatuBaris)
                                        <div class="font-bold text-xs">{{ $teksSatuBaris }}</div>
                                    @else
                                        <div class="font-medium {{ $presence && $presence->status_kehadiran === 'Telat' ? 'text-amber-600 font-bold' : '' }}">{{ $teksMasuk }}</div>
                                        <div class="border-t border-slate-300/50 my-0.5"></div>
                                        <div class="text-[8px] text-slate-500">{!! $teksPulang !!}</div>
                                    @endif
                                </td>
                            @endfor
                            
                            <td class="border border-slate-300 font-bold text-emerald-600">{{ $rekapStats['hadir'] }}</td>
                            <td class="border border-slate-300 font-bold text-amber-500">{{ $rekapStats['telat'] }}</td>
                            <td class="border border-slate-300 font-bold text-blue-600">{{ $rekapStats['izin_sakit'] }}</td>
                            <td class="border border-slate-300 font-bold text-red-600">{{ $rekapStats['alpa'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 flex gap-4 text-xs min-w-[800px]">
                <span class="font-bold">Keterangan:</span>
                <span class="flex items-center gap-1"><div class="w-3 h-3 bg-emerald-100 border border-emerald-300"></div> Hadir/Tepat Waktu</span>
                <span class="flex items-center gap-1"><div class="w-3 h-3 bg-amber-100 border border-amber-300"></div> Telat</span>
                <span class="flex items-center gap-1"><div class="w-3 h-3 bg-blue-100 border border-blue-300"></div> S / I (Sakit/Izin)</span>
                <span class="flex items-center gap-1"><div class="w-3 h-3 bg-red-100 border border-red-300"></div> A (Alpa)</span>
                <span class="flex items-center gap-1"><div class="w-3 h-3 bg-slate-200 border border-slate-300"></div> L (Libur)</span>
            </div>

            <div class="mt-12 flex justify-center text-sm min-w-[800px]">
                <div class="text-center">
                    <p>Yogyakarta, {{ today()->translatedFormat('d F Y') }}</p>
                    <p class="font-bold mt-1" id="ttd-jabatan">Kepala BPBD</p> 
                    <br><br><br><br>
                    <p class="font-bold underline" id="ttd-nama">(.......................................)</p> 
                    <p>NIP. <span id="ttd-nip">-</span></p> 
                </div>
            </div>
        @endif
    </div>

<div id="modalPejabat" class="no-print fixed inset-0 z-[100] hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-2xl w-full max-w-md shadow-2xl mx-4 transform transition-all">
        <h3 class="text-xl font-bold text-slate-800 mb-1">Tambah Penandatangan</h3>
        <p class="text-sm text-slate-500 mb-5">Tambahkan data pejabat baru untuk keperluan TTD laporan.</p>
        
        <form action="{{ route('admin.pejabats.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Nama Lengkap (Beserta Gelar)</label>
                <input type="text" name="nama" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Dr. Budi Santoso, M.Si" required>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Jabatan</label>
                <input type="text" name="jabatan" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Kepala Pelaksana BPBD" required>
            </div>
            <div class="mb-6">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">NIP (Opsional)</label>
                <input type="text" name="nip" maxlength="18" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Masukkan 18 digit NIP...">
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalPejabat').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors shadow-lg shadow-blue-600/20">Simpan Pejabat</button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateTTD() {
        const select = document.getElementById('select-pejabat');
        const selectedOption = select.options[select.selectedIndex];
        const btnHapus = document.getElementById('btn-hapus-pejabat');
        
        if(selectedOption.value) {
            document.getElementById('ttd-nama').innerText = selectedOption.getAttribute('data-nama');
            document.getElementById('ttd-jabatan').innerText = selectedOption.getAttribute('data-jabatan');
            document.getElementById('ttd-nip').innerText = selectedOption.getAttribute('data-nip') || '-';
            
            btnHapus.classList.remove('hidden');
        } else {
            btnHapus.classList.add('hidden');
        }
    }
    
    function konfirmasiHapus() {
        const select = document.getElementById('select-pejabat');
        const idPejabat = select.value;

        if(!idPejabat) return;

        Swal.fire({
            title: 'Hapus Penandatangan?',
            text: "Data pejabat ini akan musnah permanen dari database!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Sikat!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
        }).then((result) => {
            if (result.isConfirmed) {
                // Eksekusi hapus pake form rahasia
                const formRahasia = document.getElementById('form-hapus-rahasia');
                formRahasia.action = `/admin/pejabats/${idPejabat}`;
                formRahasia.submit();
            }
        });
    }

    function printRekap() {
        const originalTitle = document.title;
        const bulanTahun = '{{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat("F") }} {{ $tahun }}';
        
        document.title = `Rekapitulasi Absensi Bulan ${bulanTahun}`;
        window.print();
        
        setTimeout(() => { document.title = originalTitle; }, 500);
    }

    window.onload = function() {
        // Setup TTD awal
        const select = document.getElementById('select-pejabat');
        if(select.options.length > 1) {
            select.selectedIndex = 1; 
            updateTTD();
        }

        // Matiin highlight orange Monitor Presensi di Sidebar (jika ada)
        document.querySelectorAll('aside a, .sidebar a').forEach(link => {
            const href = link.getAttribute('href');
            if (href && href.includes('/presences') && !href.includes('/rekap')) {
                link.classList.remove('bg-orange-500', 'text-white', 'shadow-lg', 'shadow-orange-500/30');
                link.classList.add('text-slate-400', 'hover:text-white', 'hover:bg-slate-800');
            }
        });
        
        // SweetAlert Notifikasi Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 1500,
                customClass: { popup: 'rounded-2xl' }
            });
        @endif
    }
</script>
@endsection