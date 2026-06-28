@extends('admin.dashboard')

@section('content')
    <!-- KONTAINER UTAMA (Tambahin flex justify-center biar kontennya ke tengah) -->
    <div class="flex justify-center items-start w-full">
        <div class="w-full max-w-4xl">
            
            <!-- HEADER HALAMAN -->
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-orange-500 shadow-sm border border-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Pusat Bantuan & FAQ</h2>
                    <p class="text-slate-500 mt-1 text-sm">Panduan penggunaan Sistem Informasi Manajemen Presensi BPBD DIY.</p>
                </div>
            </div>

            <!-- KONTEN FAQ (Accordion Alpine.js) -->
            <div class="bg-white rounded-3xl shadow-md border border-transparent p-6 md:p-10 relative overflow-hidden" x-data="{ active: 1 }">
                
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-orange-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>

                <h3 class="text-base font-bold text-slate-800 mb-6 relative z-10 border-b border-slate-100 pb-4">Pertanyaan yang Sering Diajukan</h3>

                <!-- BUNGKUSAN PERTANYAAN -->
                <div class="space-y-3 relative z-10">
                    
                    <!-- Pertanyaan 1 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 1 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 1 ? null : 1" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Bagaimana cara mengatur lokasi absen (Geofencing)?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 1" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Anda dapat menuju ke menu <b>Zona Presensi Multi</b>. Klik tombol "Tambah Zona", kemudian masukkan nama zona, atur radius maksimal yang diizinkan, dan tentukan titik pusat koordinat langsung melalui interaksi peta.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 2 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 2 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 2 ? null : 2" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Bagaimana perhitungan status "Telat" bekerja?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 2" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Sistem membaca aturan dari menu <b>Manajemen Shift</b>. Status kehadiran dihitung dari <i>Jam Masuk</i> ditambah dengan <i>Toleransi Telat Masuk (dalam menit)</i>. Jika lebih dari itu, sistem mendeteksi sebagai Telat.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 3 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 3 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 3 ? null : 3" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Apa yang harus dilakukan jika pegawai mati lampu atau error device?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 3" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Buka menu <b>Monitor Presensi</b>, cari nama pegawai pada hari tersebut, lalu klik tombol "Ubah". Admin dapat menyesuaikan status kehadirannya secara manual menjadi Tepat Waktu, Izin, atau Sakit.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 4 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 4 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 4 ? null : 4" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Bagaimana cara reset password pegawai yang lupa?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 4" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Menuju ke menu <b>Data Pegawai</b>, klik tombol "Edit" pada pegawai yang bersangkutan. Pada form bagian bawah, masukkan password baru di kolom Reset Password lalu klik simpan.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 5 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 5 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 5 ? null : 5" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Mengapa form presensi tidak muncul di aplikasi Pegawai?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 5" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Hal ini terjadi karena jadwal belum di-*plotting*. Pastikan Anda sudah mengatur jadwal pegawai tersebut melalui menu <b>Jadwal Presensi</b> untuk bulan dan tanggal yang aktif.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 6 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 6 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 6 ? null : 6" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Apakah data presensi yang sudah masuk bisa dihapus permanen?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 6 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 6" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Tidak bisa. Demi keamanan dan integritas <i>Audit Trail</i> sistem pemerintahan, data presensi yang telah disubmit hanya bisa diubah statusnya, tidak dapat dihapus dari database secara permanen.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 7 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 7 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 7 ? null : 7" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Bagaimana cara kerja fitur Pengumuman?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 7 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 7" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Anda dapat menulis informasi penting melalui menu <b>Kelola Pengumuman</b>. Setiap pengumuman yang di-set "Aktif" akan langsung muncul secara <i>real-time</i> di Dashboard aplikasi semua Pegawai.
                            </div>
                        </div>
                    </div>

                    <!-- Pertanyaan 8 -->
                    <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300" :class="active === 8 ? 'ring-2 ring-orange-500/20 border-orange-500/50 bg-orange-50/30' : 'bg-white hover:bg-slate-50'">
                        <button @click="active = active === 8 ? null : 8" class="w-full text-left px-5 py-3.5 flex items-center justify-between font-bold text-slate-800 focus:outline-none text-sm">
                            <span class="flex items-center gap-3">
                                <span class="text-orange-500 text-base">Q.</span> Bagaimana cara mencetak Laporan PDF Bulanan?
                            </span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="active === 8 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="active === 8" x-collapse>
                            <div class="px-5 pb-4 pt-1 text-slate-600 text-xs leading-relaxed border-t border-slate-100 mt-2">
                                <span class="text-slate-400 font-bold mr-1">A.</span> Buka menu <b>Rekap Presensi</b>, filter periode bulan dan tahun, lalu pastikan Anda sudah memilih "Pejabat Penandatangan" pada dropdown. Setelah itu, klik tombol cetak untuk men-generate file PDF rekapan.
                            </div>
                        </div>
                    </div>

                </div>
                
                <!-- KOTAK HUBUNGI IT SUPPORT (Nengah & WA Link) -->
                <div class="mt-10 bg-slate-50 rounded-2xl p-6 border border-slate-100 text-center relative z-10 flex flex-col items-center">
                    <p class="text-sm text-slate-500 font-medium">Masih mengalami kendala atau menemukan bug pada sistem?</p>
                    
                    <!-- GANTI NOMOR WA DI BAWAH INI (Awalan 62) -->
                    <a href="https://wa.me/6285936710657?text=Halo%20IT%20Support%20BPBD,%20saya%20butuh%20bantuan%20terkait%20sistem%20e-Presensi." target="_blank" class="inline-flex mt-4 px-6 py-2.5 bg-slate-800 hover:bg-emerald-600 text-white text-sm font-bold rounded-xl transition-all shadow-md items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Hubungi IT Support
                    </a>
                </div>
            </div>
            
        </div>
    </div>
@endsection