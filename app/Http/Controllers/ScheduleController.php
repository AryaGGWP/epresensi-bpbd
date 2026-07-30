<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Shift;
use App\Models\Schedule; 
use Carbon\Carbon; 

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // GANTI JADI PAGINATE BIAR GAK MENTOK KE BAWAH
        $pegawais = Pegawai::paginate(8)->withQueryString()->onEachSide(1); 
        $shifts = Shift::all();

        $selectedMonth = $request->input('month', Carbon::now()->month);
        $selectedYear = $request->input('year', Carbon::now()->year);

        $selectedDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
        $daysInMonth = $selectedDate->daysInMonth; 
        $monthName = $selectedDate->translatedFormat('F Y'); 

        $existingSchedules = Schedule::whereMonth('tanggal', $selectedMonth)
                                    ->whereYear('tanggal', $selectedYear)
                                    ->get()
                                    ->groupBy('pegawai_id'); 

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[$m] = Carbon::create()->month($m)->translatedFormat('F');
        }
        $years = [];
        $currentYear = Carbon::now()->year;
        for ($y = $currentYear; $y <= $currentYear + 1; $y++) { 
            $years[$y] = $y;
        }

        return view('admin.schedules.index', compact(
            'pegawais', 'shifts', 'daysInMonth', 'monthName', 
            'selectedMonth', 'selectedYear', 'months', 'years', 'existingSchedules'
        ));
    }

    public function store(Request $request)
    {
        $shiftsData = $request->input('shift');
        $selectedMonth = $request->input('selected_month');
        $selectedYear = $request->input('selected_year');
        
        if (!$shiftsData) {
            return back()->with('error', 'Tidak ada jadwal yang dipilih.');
        }

        foreach ($shiftsData as $pegawaiId => $tanggalShift) {
            foreach ($tanggalShift as $tanggalHari => $shiftId) {
                
                $dateFormatted = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, $tanggalHari)->format('Y-m-d');

                // FITUR BARU: Kalau admin nge-set jadi "-", HAPUS data dari database!
                if ($shiftId == null) {
                    \App\Models\Schedule::where('pegawai_id', $pegawaiId)
                                        ->where('tanggal', $dateFormatted)
                                        ->delete();
                    continue; 
                }

                $statusKehadiran = 'Hadir'; 
                $finalShiftId = $shiftId;

                if ($shiftId === 'L') {
                    $statusKehadiran = 'Libur';
                    $finalShiftId = null; 
                }

                \App\Models\Schedule::updateOrCreate(
                    [
                        'pegawai_id' => $pegawaiId,
                        'tanggal' => $dateFormatted,
                    ],
                    [
                        'shift_id' => $finalShiftId,
                        'status_kehadiran' => $statusKehadiran,
                    ]
                );
            }
        }

        return redirect()->route('admin.schedules.index', ['month' => $selectedMonth, 'year' => $selectedYear])->with('success', 'Jadwal presensi BPBD berhasil disimpan!');
    }

    // FUNGSI BARU: RESET JADWAL 1 BULAN FULL
    public function reset(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        // Hapus semua data di bulan dan tahun yang dipilih
        Schedule::whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->delete();

        return redirect()->route('admin.schedules.index', ['month' => $month, 'year' => $year])
                         ->with('success', 'Semua jadwal di bulan ini berhasil dikosongkan!');
    }

    // FUNGSI BARU: CETAK JADWAL (HALAMAN PRINT)
    public function cetak(Request $request)
    {
        $pegawais = Pegawai::all(); 
        $shifts = Shift::all();

        $selectedMonth = $request->input('month', Carbon::now()->month);
        $selectedYear = $request->input('year', Carbon::now()->year);

        $selectedDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
        $daysInMonth = $selectedDate->daysInMonth; 
        $monthName = $selectedDate->translatedFormat('F Y'); 
        $yearName = $selectedYear;

        $existingSchedules = Schedule::whereMonth('tanggal', $selectedMonth)
                                    ->whereYear('tanggal', $selectedYear)
                                    ->get()
                                    ->groupBy('pegawai_id'); 

        return view('admin.schedules.cetak', compact(
            'pegawais', 'shifts', 'daysInMonth', 'monthName', 'yearName',
            'selectedMonth', 'selectedYear', 'existingSchedules'
        ));
    }
}