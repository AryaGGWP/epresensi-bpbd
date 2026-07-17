<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Login | e-Presensi BPBD</title>
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans flex items-center justify-center min-h-screen p-4 relative overflow-hidden">

    <!-- Dekorasi Background -->
    <div class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-orange-100 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-blue-100 rounded-full blur-3xl opacity-50 pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">
        
        <a href="/" class="group flex items-center gap-2 text-slate-500 hover:text-orange-600 font-bold text-sm mb-8 transition-colors w-fit mx-auto md:mx-0">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>

        <div class="bg-white border border-slate-100 rounded-[2rem] p-8 md:p-10 shadow-2xl shadow-slate-200/50 relative overflow-hidden">
            
            <div class="text-center mb-8">
                <img src="{{ asset('logo-bpbd.png') }}" alt="Logo BPBD" class="w-16 h-16 mx-auto mb-4 drop-shadow-sm">
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Selamat Datang! 👋</h2>
                <p class="text-slate-500 text-sm mt-1">Silakan masuk menggunakan kredensial Anda.</p>
            </div>
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-500 text-sm p-4 rounded-xl mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div class="group">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 group-focus-within:text-blue-600 transition-colors">Username / NIK</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="identifier" required 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white hover:bg-slate-100 transition-all">
                    </div>
                </div>

                <div class="group">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 group-focus-within:text-blue-600 transition-colors">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" required 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white hover:bg-slate-100 transition-all">
                    </div>
                </div>

                <div class="flex items-center justify-between mb-6 mt-2">
                    <!-- Kiri: Checkbox Ingat Saya -->
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer">
                        <span class="text-sm font-medium text-slate-500 group-hover:text-slate-800 transition-colors">Ingat Saya</span>
                    </label>

                    <!-- Kanan: Link Lupa Password (Teks dipendekin biar UI rapi) -->
                    <a href="https://api.whatsapp.com/send?phone=6285936710657&text=Halo%20Admin%2C%20saya%20pegawai%20BPBD%20lupa%20password%20akun%20e-Presensi.%20Mohon%20bantuannya%20untuk%20mereset%20password%20saya.%0A%0ABerikut%20data%20diri%20saya%3A%0ANama%20%3A%20%5BIsi%20Nama%20Anda%5D%0ANIK%20%3A%20%5BIsi%20NIK%20Anda%5D%0A%0ATerima%20kasih." target="_blank" class="text-sm font-bold text-blue-600 hover:text-blue-700 hover:underline transition-all">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit" 
                        class="w-full bg-slate-900 text-white font-bold py-3.5 rounded-xl hover:bg-orange-500 hover:shadow-lg hover:shadow-orange-500/30 hover:-translate-y-0.5 transition-all duration-300 mt-6 flex justify-center items-center gap-2">
                    Masuk ke Sistem
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
        </div>
        
        <!-- Pemanis Tambahan di bawah Login Card -->
        <p class="text-center text-xs font-medium text-slate-400 mt-8">
            Hanya untuk pegawai terdaftar Badan Penanggulangan Bencana Daerah DIY.
        </p>
    </div>
</body>
</html>