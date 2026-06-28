@extends('admin.dashboard')

@section('content')
    <style>
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear { display: none; }
    </style>

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.pegawai') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-800 shadow-sm transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Registrasi Pegawai Baru</h2>
            <p class="text-slate-500 mt-1 text-sm">Tambahkan data pegawai baru ke dalam sistem BPBD.</p>
        </div>
    </div>

    <div class="flex justify-center items-start">
        <div class="w-full max-w-3xl bg-white rounded-3xl border border-transparent shadow-md p-8 md:p-10 relative overflow-hidden">
            
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-blue-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-orange-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>

            <div class="mb-8 relative z-10 text-center">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 rotate-3 shadow-inner border border-blue-100">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Data Diri Pegawai</h2>
                <p class="text-slate-500 text-sm mt-1">Pastikan NIK dan Nomor HP diisi dengan benar untuk keperluan akses.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 text-red-500 p-4 rounded-xl mb-6 text-sm border border-red-100 relative z-10 flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.pegawai.store') }}" method="POST" class="space-y-6 relative z-10" autocomplete="off">
                @csrf
                
                <div class="group">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="nama" required value="{{ old('nama') }}"
                               oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')"
                               placeholder="Cth: Budi Santoso"
                               class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all bg-slate-50 hover:bg-slate-100 focus:bg-white hover:-translate-y-0.5">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2">NIK KTP</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </div>
                            <input type="text" inputmode="numeric" name="nik" required minlength="16" maxlength="16" value="{{ old('nik') }}"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                   placeholder="16 Digit Angka NIK"
                                   class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all bg-slate-50 hover:bg-slate-100 focus:bg-white hover:-translate-y-0.5">
                        </div>
                    </div>
                    
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nomor HP (WhatsApp)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="text" inputmode="numeric" name="no_hp" required minlength="10" maxlength="13" value="{{ old('no_hp') }}"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                   placeholder="Cth: 08123456789"
                                   class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all bg-slate-50 hover:bg-slate-100 focus:bg-white hover:-translate-y-0.5">
                        </div>
                    </div>
                </div>

                <div class="group">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Password Akses Sistem</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" id="passwordInput" name="password" required minlength="8" maxlength="32" autocomplete="new-password" 
                               placeholder="Minimal 8 Karakter"
                               class="w-full pl-11 pr-12 py-3.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all bg-slate-50 hover:bg-slate-100 focus:bg-white hover:-translate-y-0.5">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-4 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 012.35-3.15M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mt-2 flex gap-1">
                        <div id="strengthBar" class="h-1.5 w-full bg-slate-200 rounded-full overflow-hidden transition-all duration-300">
                            <div id="strengthFill" class="h-full w-0 bg-red-500 transition-all duration-300"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-1">
                        <p id="strengthText" class="text-[10px] text-slate-400 font-medium ml-1">Kekuatan password: Belum diisi</p>
                        <p id="maxLengthWarning" class="text-[10px] text-red-500 font-bold mr-1 hidden">Batas maksimal 32 karakter tercapai!</p>
                    </div>
                </div>

                <div class="pt-8 mt-6 border-t border-slate-100 flex items-center justify-end gap-4">
                    <a href="{{ route('admin.pegawai') }}" class="px-6 py-3 text-slate-500 font-bold hover:bg-slate-100 rounded-xl transition-colors">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/30 hover:shadow-blue-500/50 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Data Pegawai
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const iconContainer = document.getElementById('eyeIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                iconContainer.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>`;
            } else {
                input.type = 'password';
                iconContainer.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 012.35-3.15M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>`;
            }
        }

        const passwordInput = document.getElementById('passwordInput');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        const maxLengthWarning = document.getElementById('maxLengthWarning');

        passwordInput.addEventListener('input', function() {
            const val = this.value;
            
            if (val.length >= 32) {
                maxLengthWarning.classList.remove('hidden');
                this.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500/20');
                this.classList.remove('focus:border-blue-500', 'focus:ring-blue-500/10');
            } else {
                maxLengthWarning.classList.add('hidden');
                this.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500/20');
                this.classList.add('focus:border-blue-500', 'focus:ring-blue-500/10');
            }

            let strength = 0;
            if (val.length === 0) strength = 0;
            else if (val.length < 6) strength = 25;
            else if (val.length < 10) strength = 50;
            else strength = 100;

            strengthFill.style.width = strength + "%";

            if (val.length === 0) {
                strengthFill.style.backgroundColor = '#e2e8f0'; 
                strengthText.innerText = "Kekuatan password: Belum diisi";
            } else if (strength === 25) {
                strengthFill.style.backgroundColor = '#ef4444'; 
                strengthText.innerText = "Kekuatan password: Lemah";
            } else if (strength === 50) {
                strengthFill.style.backgroundColor = '#f59e0b'; 
                strengthText.innerText = "Kekuatan password: Sedang";
            } else {
                strengthFill.style.backgroundColor = '#22c55e'; 
                strengthText.innerText = "Kekuatan password: Kuat";
            }
        });
    </script>
@endsection