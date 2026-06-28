<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Jadwal - {{ $monthName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS Khusus Biar Warna Background Tetap Ke-Print di Kertas */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { size: landscape; margin: 10mm; }
        }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
    </style>
</head>
<body class="bg-white text-black p-4 text-xs font-sans" onload="window.print()">

    <div class="text-center font-bold mb-6 text-sm">
        <p>JADWAL PIKET GUDANG LOGISTIK</p>
        <p>BADAN PENANGGULANGAN BENCANA DAERAH DIY</p>
        <p>TAHUN {{ $yearName }}</p>
    </div>

    <div class="mb-4">
        <table class="w-auto border-2 border-black font-bold">
            <tr>
                <td class="bg-red-600 text-white w-8">0</td>
                <td class="text-left px-2">= LIBUR</td>
            </tr>
            @foreach($shifts as $index => $shift)
            @php $bgClass = $index == 0 ? 'bg-[#c6efce]' : 'bg-[#ffeb9c]'; @endphp
            <tr>
                <td class="{{ $bgClass }} w-8">{{ $shift->id }}</td>
                <td class="text-left px-2">= {{ strtoupper($shift->nama_shift) }} = {{ substr($shift->jam_masuk, 0, 5) }} - {{ substr($shift->jam_pulang, 0, 5) }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="font-bold mb-1">{{ $monthName }}</div>
    <table class="w-full border-2 border-black">
        <thead class="font-bold bg-gray-100">
            <tr>
                <th rowspan="2" class="w-32">NAMA PEGAWAI</th>
                @for($i = 1; $i <= $daysInMonth; $i++)
                    <th>{{ $i }}</th>
                @endfor
            </tr>
            <tr>
                @for($i = 1; $i <= $daysInMonth; $i++)
                    @php
                        $namaHari = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, $i)->locale('id')->isoFormat('dd');
                        $isWeekend = ($namaHari == 'Mg' || $namaHari == 'Sb') ? 'text-red-600' : '';
                    @endphp
                    <th class="{{ $isWeekend }}">{{ strtoupper($namaHari) }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach($pegawais as $pegawai)
            <tr>
                <td class="text-left px-2 font-bold">{{ strtoupper($pegawai->nama) }}</td>
                @for($i = 1; $i <= $daysInMonth; $i++)
                    @php
                        $pegawaiSchedules = $existingSchedules->get($pegawai->id);
                        $daySchedule = $pegawaiSchedules ? $pegawaiSchedules->firstWhere('tanggal', \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, $i)->format('Y-m-d')) : null;
                        
                        $displayValue = '';
                        $bgColor = '';
                        $textColor = '';
                        
                        if($daySchedule) {
                            if($daySchedule->status_kehadiran === 'Libur') {
                                $displayValue = '0';
                                $bgColor = 'bg-red-600';
                                $textColor = 'text-white font-bold';
                            } else {
                                $displayValue = $daySchedule->shift_id;
                                if($daySchedule->shift_id == 1) {
                                    $bgColor = 'bg-[#c6efce]';
                                    $textColor = 'text-[#006100] font-bold';
                                } elseif($daySchedule->shift_id == 2) {
                                    $bgColor = 'bg-[#ffeb9c]';
                                    $textColor = 'text-[#9c6500] font-bold';
                                }
                            }
                        }
                    @endphp
                    <td class="{{ $bgColor }} {{ $textColor }}">{{ $displayValue }}</td>
                @endfor
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>