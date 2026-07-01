@extends('layouts.pegawai')

@section('title', 'Bantuan & FAQ - e-Presensi BPBD')

@section('content')
<div class="py-4 md:py-6 space-y-6 w-full max-w-4xl mx-auto mb-20 md:mb-0">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-8 rounded-[2rem] shadow-lg text-white relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-3xl font-black tracking-tight mb-2">Bantuan & FAQ</h2>
            <p class="text-blue-100 max-w-lg">Panduan cepat penggunaan Sistem Informasi Presensi BPBD DIY.</p>
        </div>
        <svg class="absolute -bottom-10 -right-10 w-48 h-48 text-white opacity-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
    </div>

    <div class="bg-white p-2 md:p-6 rounded-[2rem] shadow-sm border border-slate-100" x-data="{ active: null }">
        <h3 class="text-lg font-bold text-slate-800 mb-4 px-4">Pertanyaan yang Sering Diajukan</h3>
        
        <div class="space-y-3">
            <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 1 ? 'border-orange-300 ring-4 ring-orange-50' : ''">
                <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-4 bg-white hover:bg-slate-50 transition-colors text-left">
                    <span class="font-bold text-slate-700 flex items-center gap-2">
                        <span class="text-orange-500">Q.</span> Bagaimana jika saya lupa absen pulang?
                    </span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="active === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="active === 1" x-collapse>
                    <div class="p-4 pt-0 text-sm text-slate-500 bg-white border-t border-slate-100">
                        <span class="font-bold text-slate-400 mr-1">A.</span> Jika Anda lupa melakukan absen pulang hingga hari berganti, sistem akan menganggap Anda tidak melakukan absensi pulang (kosong). Silakan lapor ke admin untuk penyesuaian data.
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 2 ? 'border-orange-300 ring-4 ring-orange-50' : ''">
                <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-4 bg-white hover:bg-slate-50 transition-colors text-left">
                    <span class="font-bold text-slate-700 flex items-center gap-2">
                        <span class="text-orange-500">Q.</span> Mengapa status saya "Pulang Cepat"?
                    </span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="active === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="active === 2" x-collapse>
                    <div class="p-4 pt-0 text-sm text-slate-500 bg-white border-t border-slate-100">
                        <span class="font-bold text-slate-400 mr-1">A.</span> Status "Pulang Cepat" muncul secara otomatis jika Anda menekan tombol absen pulang *sebelum* jam kepulangan shift yang terdaftar berakhir.
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 3 ? 'border-orange-300 ring-4 ring-orange-50' : ''">
                <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-4 bg-white hover:bg-slate-50 transition-colors text-left">
                    <span class="font-bold text-slate-700 flex items-center gap-2">
                        <span class="text-orange-500">Q.</span> Lokasi GPS saya meleset jauh, apa solusinya?
                    </span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="active === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="active === 3" x-collapse>
                    <div class="p-4 pt-0 text-sm text-slate-500 bg-white border-t border-slate-100">
                        <span class="font-bold text-slate-400 mr-1">A.</span> Pastikan GPS/Location di HP Anda menyala (High Accuracy). Jika masih meleset, cobalah berpindah ke area terbuka (luar ruangan) sebentar agar sinyal satelit dapat ditangkap browser.
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 4 ? 'border-orange-300 ring-4 ring-orange-50' : ''">
                <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-4 bg-white hover:bg-slate-50 transition-colors text-left">
                    <span class="font-bold text-slate-700 flex items-center gap-2">
                        <span class="text-orange-500">Q.</span> Bolehkah saya absen menggunakan HP rekan kerja?
                    </span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="active === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="active === 4" x-collapse>
                    <div class="p-4 pt-0 text-sm text-slate-500 bg-white border-t border-slate-100">
                        <span class="font-bold text-slate-400 mr-1">A.</span> Sistem ini dilengkapi dengan pendeteksi Device dan IP Address. Sangat disarankan untuk selalu menggunakan perangkat pribadi Anda untuk menghindari peringatan Anti-Fraud di sisi Admin.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection