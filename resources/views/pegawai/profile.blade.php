@extends('layouts.pegawai')

@section('title', 'Profil Saya - e-Presensi BPBD')

@section('content')
<div class="py-4 md:py-6 space-y-6 max-w-3xl mx-auto">

    <!-- Header Halaman -->
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center shrink-0 border border-orange-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Profil Pegawai</h2>
            <p class="text-sm text-slate-500">Kelola foto profil dan lihat informasi akun Anda.</p>
        </div>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
    <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl mb-6 text-sm border border-emerald-100 flex items-center gap-3 shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <!-- Alert Error -->
    @if($errors->any())
    <div class="bg-red-50 text-red-500 p-4 rounded-2xl mb-6 text-sm border border-red-100 flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-bold">{{ $errors->first() }}</span>
    </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden relative">
        
        <!-- Ornamen Latar -->
        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-r from-orange-500 to-orange-400"></div>

        <div class="p-6 md:p-10 relative z-10">
            <form action="{{ route('pegawai.profile.update') }}" method="POST" enctype="multipart/form-data" 
                  x-data="{ 
                      photoPreview: '{{ $pegawai->foto ? asset('profil_pegawai/' . $pegawai->foto) : 'https://ui-avatars.com/api/?name='.urlencode($pegawai->nama).'&background=fff&color=ea580c&bold=true&size=200' }}',
                      updatePreview(event) {
                          const reader = new FileReader();
                          reader.onload = (e) => { this.photoPreview = e.target.result; };
                          reader.readAsDataURL(event.target.files[0]);
                      }
                  }">
                @csrf
                @method('PUT')

                <!-- BAGIAN FOTO PROFIL -->
                <div class="flex flex-col items-center mb-10 mt-4">
                    <div class="relative group">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white overflow-hidden shadow-xl bg-white">
                            <img :src="photoPreview" class="w-full h-full object-cover" alt="Foto Profil">
                        </div>
                        
                        <!-- Tombol Ubah Foto -->
                        <label class="absolute bottom-0 right-2 w-10 h-10 bg-white text-orange-600 rounded-full flex items-center justify-center shadow-lg border border-slate-100 cursor-pointer hover:bg-orange-50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <input type="file" name="foto" accept="image/*" class="hidden" @change="updatePreview">
                        </label>
                    </div>
                    <p class="text-[10px] text-slate-400 font-bold mt-4 tracking-wider uppercase">Format: JPG, PNG. Maks: 2MB.</p>
                </div>

                <!-- FORM DATA DIRI (Read Only) -->
                <div class="space-y-5">
                    <div class="group">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nama Lengkap</label>
                        <input type="text" value="{{ $pegawai->nama }}" readonly class="w-full bg-slate-50 border border-slate-200 text-slate-600 font-bold rounded-xl px-4 py-3.5 focus:outline-none cursor-not-allowed">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="group">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" value="{{ $pegawai->nik }}" readonly class="w-full bg-slate-50 border border-slate-200 text-slate-600 font-bold rounded-xl px-4 py-3.5 focus:outline-none cursor-not-allowed">
                        </div>
                        <div class="group">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nomor HP (WhatsApp)</label>
                            <input type="text" value="{{ $pegawai->no_hp }}" readonly class="w-full bg-slate-50 border border-slate-200 text-slate-600 font-bold rounded-xl px-4 py-3.5 focus:outline-none cursor-not-allowed">
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Kata Sandi (Password)</label>
                        <div class="relative">
                            <input type="password" value="********" readonly class="w-full bg-slate-50 border border-slate-200 text-slate-400 font-bold rounded-xl px-4 py-3.5 focus:outline-none cursor-not-allowed">
                            <div class="absolute inset-y-0 right-4 flex items-center">
                                <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-2 flex items-start gap-1.5 p-3 bg-blue-50 rounded-lg border border-blue-100">
                            <svg class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-xs text-blue-700 font-medium leading-relaxed">Ingin mengganti password, nama, atau NIK? Silakan hubungi <strong>Admin/Pengelola BPBD</strong>.</p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="mt-10 pt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="w-full md:w-auto px-8 py-3.5 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl shadow-lg shadow-orange-500/30 hover:shadow-orange-500/50 transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection