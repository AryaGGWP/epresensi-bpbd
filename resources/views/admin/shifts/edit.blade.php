@extends('admin.dashboard')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style> 
        .flatpickr-input[readonly] { background-color: #f8fafc; }
    </style>

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.shifts.index') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-800 shadow-sm transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Data Shift</h2>
            <p class="text-slate-500 mt-1 text-sm">Ubah jam operasional dan aturan toleransi.</p>
        </div>
    </div>

    <div class="flex justify-center items-start">
        <div class="w-full max-w-3xl bg-white rounded-3xl border border-transparent shadow-md p-8 md:p-10 relative overflow-hidden">
            
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-orange-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
            
            <div class="mb-8 relative z-10 text-center">
                <div class="w-16 h-16 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-4 rotate-3 shadow-inner border border-orange-100">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Perbarui Jam & Aturan Shift</h2>
            </div>

            <form id="editShiftForm" action="{{ route('admin.shifts.update', $shift->id) }}" method="POST" class="space-y-6 relative z-10">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Shift</label>
                    <input type="text" name="nama_shift" value="{{ old('nama_shift', $shift->nama_shift) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all hover:bg-slate-100 focus:bg-white" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jam Masuk</label>
                        <div class="relative">
                            <input type="text" name="jam_masuk" value="{{ old('jam_masuk', substr($shift->jam_masuk, 0, 5)) }}" class="time-picker w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all cursor-pointer hover:bg-slate-100" required placeholder="Pilih Jam">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jam Pulang</label>
                        <div class="relative">
                            <input type="text" name="jam_pulang" value="{{ old('jam_pulang', substr($shift->jam_pulang, 0, 5)) }}" class="time-picker w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 outline-none transition-all cursor-pointer hover:bg-slate-100" required placeholder="Pilih Jam">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100 my-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Toleransi Telat Masuk</label>
                        <div class="relative">
                            <input type="number" name="toleransi_telat_masuk" value="{{ old('toleransi_telat_masuk', $shift->toleransi_telat_masuk) }}" min="0" class="w-full pl-4 pr-16 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all hover:bg-slate-100 focus:bg-white" required>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400 font-medium text-sm border-l border-slate-200 pl-3">Menit</div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Toleransi Pulang Cepat</label>
                        <div class="relative">
                            <input type="number" name="toleransi_pulang_cepat" value="{{ old('toleransi_pulang_cepat', $shift->toleransi_pulang_cepat) }}" min="0" class="w-full pl-4 pr-16 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all hover:bg-slate-100 focus:bg-white" required>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400 font-medium text-sm border-l border-slate-200 pl-3">Menit</div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 flex gap-4 border-t border-slate-100">
                    <a href="{{ route('admin.shifts.index') }}" class="w-1/3 py-3 px-4 text-center bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 font-bold transition-all">Batal</a>
                    <button type="submit" class="w-2/3 py-3 px-4 bg-orange-500 hover:bg-orange-600 text-white rounded-xl font-bold transition-all shadow-md shadow-orange-500/30 hover:-translate-y-0.5">Update Data Shift</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Init Time Picker
        flatpickr(".time-picker", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true
        });

        // Konfirmasi SweetAlert
        document.getElementById('editShiftForm').addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Yakin Update Shift?',
                text: "Perubahan jam akan langsung berpengaruh pada perhitungan telat presensi hari ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f97316', // orange-500
                cancelButtonColor: '#94a3b8',  // slate-400
                confirmButtonText: 'Ya, Update!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl shadow-xl',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold',
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });
    </script>
@endsection