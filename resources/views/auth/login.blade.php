<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Login | e-Presensi BPBD</title>
    <style> 
        body { font-family: 'Plus Jakarta Sans', sans-serif; } 
        
        /* Animasi Orbs */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }

        /* Efek Kaca */
        .glass-card {
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans flex items-center justify-center min-h-screen p-4 relative overflow-hidden selection:bg-blue-500 selection:text-white">

    <!-- BACKGROUND ORBS (Sama kayak Landing Page biar senada) -->
    <div class="fixed inset-0 w-full h-full overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-400/40 rounded-full mix-blend-multiply filter blur-[100px] animate-blob"></div>
        <div class="absolute top-[20%] right-[-10%] w-96 h-96 bg-orange-400/40 rounded-full mix-blend-multiply filter blur-[100px] animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-emerald-400/30 rounded-full mix-blend-multiply filter blur-[100px] animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        
        <!-- Tombol Kembali -->
        <a href="/" class="group flex items-center gap-2 text-slate-600 hover:text-blue-600 font-bold text-sm mb-6 transition-colors w-fit mx-auto md:mx-0 bg-white/40 backdrop-blur-md px-4 py-2 rounded-full border border-white/50 shadow-sm">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>

        <!-- KOTAK LOGIN GLASSMORPHISM -->
        <div class="glass-card rounded-[2rem] p-8 md:p-10 relative overflow-hidden group">
            
            <!-- Efek Kilat pas di-hover -->
            <div class="absolute top-0 left-0 w-full h-full bg-white opacity-0 group-hover:opacity-10 translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-1000 ease-in-out skew-x-12 pointer-events-none"></div>

            <div class="text-center mb-8 relative z-10">
                <div class="inline-block p-3 bg-white/60 rounded-2xl backdrop-blur-sm border border-white/60 shadow-sm mb-4">
                    <img src="{{ asset('logo-bpbd.png') }}" alt="Logo BPBD" class="w-14 h-14 mx-auto drop-shadow-sm">
                </div>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Selamat Datang! 👋</h2>
                <p class="text-slate-600 font-medium text-sm mt-1">Silakan masuk menggunakan kredensial Anda.</p>
            </div>
            
            @if ($errors->any())
                <div class="bg-red-50/80 backdrop-blur-sm border border-red-200 text-red-600 font-medium text-sm p-4 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
                    <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5 relative z-10">
                @csrf
                <div class="group/input">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-2 group-focus-within/input:text-blue-600 transition-colors">Username / NIK</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within/input:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="identifier" required 
                               class="w-full bg-white/60 backdrop-blur-sm border border-white/60 rounded-xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-400 focus:bg-white hover:bg-white/80 transition-all text-slate-800 font-medium shadow-sm">
                    </div>
                </div>

                <div class="group/input">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-2 group-focus-within/input:text-blue-600 transition-colors">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within/input:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" required 
                               class="w-full bg-white/60 backdrop-blur-sm border border-white/60 rounded-xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-400 focus:bg-white hover:bg-white/80 transition-all text-slate-800 font-medium shadow-sm">
                    </div>
                </div>

                <div class="flex items-center justify-between mb-6 mt-2">
                    <label class="flex items-center gap-2 cursor-pointer group/check">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 bg-white/50 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer shadow-sm">
                        <span class="text-sm font-bold text-slate-600 group-hover/check:text-slate-900 transition-colors">Ingat Saya</span>
                    </label>

                    <a href="https://api.whatsapp.com/send?phone=6285936710657&text=Halo%20Admin%2C%20saya%20pegawai%20BPBD%20lupa%20password%20akun%20e-Presensi.%20Mohon%20bantuannya%20untuk%20mereset%20password%20saya.%0A%0ABerikut%20data%20diri%20saya%3A%0ANama%20%3A%20%5BIsi%20Nama%20Anda%5D%0ANIK%20%3A%20%5BIsi%20NIK%20Anda%5D%0A%0ATerima%20kasih." target="_blank" class="text-sm font-extrabold text-blue-600 hover:text-orange-500 transition-all drop-shadow-sm">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit" class="w-full bg-slate-800 border border-slate-700 text-white font-bold py-3.5 rounded-xl hover:bg-orange-500 hover:border-orange-500 hover:shadow-lg hover:shadow-orange-500/40 hover:-translate-y-1 transition-all duration-300 mt-6 flex justify-center items-center relative overflow-hidden group">
                <span class="relative z-10 flex items-center justify-center gap-2 whitespace-nowrap">
                    Masuk ke Sistem
                    <svg class="w-5 h-5 shrink-0 group-hover:translate-x-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"></path></svg>
                </span>
            </button>
            </form>
        </div>
        </div>
    </div>
</body>
</html>