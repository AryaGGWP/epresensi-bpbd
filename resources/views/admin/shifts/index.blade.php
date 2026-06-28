@extends('admin.dashboard')

@section('content')
    <div class="max-w-6xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Manajemen Shift Kerja</h2>
                <p class="text-slate-500 mt-1">Kelola jam kerja harian dan batas toleransi keterlambatan pegawai.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 px-6 py-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 px-6 py-4 bg-red-50 border border-red-100 text-red-600 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-transparent shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead class="bg-slate-50/80 text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Nama Shift</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Jam Masuk</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Jam Pulang</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Toleransi Waktu</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($shifts as $shift)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="font-bold text-slate-800 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center font-bold text-xs">
                                        {{ substr($shift->nama_shift, -1) }}
                                    </div>
                                    {{ $shift->nama_shift }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg font-bold text-sm shadow-sm border border-emerald-200">
                                    {{ substr($shift->jam_masuk, 0, 5) }} WIB
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex px-3 py-1.5 bg-rose-100 text-rose-700 rounded-lg font-bold text-sm shadow-sm border border-rose-200">
                                    {{ substr($shift->jam_pulang, 0, 5) }} WIB
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm text-slate-600 flex flex-col gap-1.5">
                                    <div class="flex items-center gap-2 bg-amber-50 px-2.5 py-1 rounded-md w-fit border border-amber-100">
                                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                        <span>Telat Masuk: <b class="text-amber-700">{{ $shift->toleransi_telat_masuk }}</b> mnt</span>
                                    </div>
                                    <div class="flex items-center gap-2 bg-blue-50 px-2.5 py-1 rounded-md w-fit border border-blue-100">
                                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                                        <span>Pulang Cepat: <b class="text-blue-700">{{ $shift->toleransi_pulang_cepat }}</b> mnt</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.shifts.edit', $shift->id) }}" class="flex items-center gap-1.5 px-3 py-1.5 text-blue-600 font-bold bg-blue-50 border border-blue-100 hover:bg-blue-600 hover:text-white rounded-lg transition-colors" title="Edit Shift">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-slate-300 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-slate-500 font-medium">Belum ada Data Shift Kerja.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection