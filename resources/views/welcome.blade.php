<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Presensi BPBD DIY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style> 
        body { font-family: 'Plus Jakarta Sans', sans-serif; } 
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .reveal-on-scroll { opacity: 0; }
        .delay-200 { animation-delay: 200ms; }
    </style>
</head>
<body class="bg-[#fbfcff] text-slate-800 font-sans min-h-screen relative overflow-x-hidden">

    <!-- Efek Latar Belakang Hero -->
    <div class="absolute top-[-10%] left-1/2 -translate-x-1/2 w-[1200px] h-[600px] opacity-40 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-b from-blue-100 via-orange-50 to-transparent blur-[100px] rounded-full"></div>
    </div>

    <!-- Header -->
    <header class="fixed w-full top-0 z-50 bg-white/70 backdrop-blur-lg border-b border-slate-200/50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-6 md:px-12 flex justify-between items-center py-4">
            <div class="flex items-center gap-3 cursor-pointer">
                <img src="{{ asset('logo-bpbd.png') }}" alt="Logo BPBD" class="w-10 h-10 object-contain drop-shadow-sm">
                <div>
                    <h1 class="font-extrabold text-lg tracking-tight text-slate-900 leading-none">BPBD DIY</h1>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">e-Presensi</p>
                </div>
            </div>
            
            <!-- TOMBOL LOGIN (Dar Der Dor Scale & Glow) -->
            <a href="{{ route('login') }}" class="relative overflow-hidden group bg-white border border-slate-200 px-6 py-2.5 rounded-full hover:border-orange-500 hover:shadow-[0_0_20px_rgba(249,115,22,0.3)] hover:scale-105 active:scale-95 transition-all duration-300 shadow-sm">
                <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-orange-400 to-orange-600 -translate-x-full group-hover:translate-x-0 transition-transform duration-300 ease-out"></span>
                <span class="relative z-10 text-sm font-bold text-slate-700 group-hover:text-white transition-colors duration-300">Login Sistem</span>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="pt-32 pb-20 px-6 relative z-10">
        <div class="max-w-5xl mx-auto text-center reveal-on-scroll animate-fade-up">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 text-slate-600 text-xs font-bold shadow-sm mb-8 hover:scale-105 transition-transform duration-300 cursor-default">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Sistem Terintregasi Real-Time
            </div>

            <h1 class="text-5xl md:text-7xl lg:text-[5rem] font-extrabold mb-8 tracking-tighter text-slate-900 leading-[1.1]">
                Cara Baru Pantau <br> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-orange-500">Kehadiran Tim BPBD</span>
            </h1>
            
            <p class="text-slate-500 mb-10 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed">
                Tinggalkan cara lama. Mulai beralih ke presensi cerdas berbasis koordinat GPS, validasi <i>selfie anti-fraud</i>, dan manajemen shift yang fleksibel.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-5">
                
                <!-- TOMBOL MULAI GUNAKAN (Ultra Dar Der Dor - Glow, Shine, Scale, Gradient) -->
                <a href="{{ route('login') }}" class="group relative px-8 py-4 w-full sm:w-auto font-bold text-white rounded-full overflow-hidden transition-all duration-300 hover:scale-105 active:scale-95 shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:shadow-[0_0_40px_rgba(37,99,235,0.6)]">
                    <span class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-600 via-blue-500 to-indigo-600 group-hover:from-blue-500 group-hover:via-indigo-500 group-hover:to-blue-600 transition-all duration-500"></span>
                    
                    <!-- Efek Shine/Kilat Putih -->
                    <span class="absolute top-0 left-0 w-full h-full bg-white opacity-0 group-hover:opacity-20 translate-x-[-100%] group-hover:translate-x-[100%] transition-all duration-700 ease-in-out skew-x-12"></span>
                    
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        Mulai Gunakan
                        <svg class="w-5 h-5 group-hover:translate-x-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </span>
                </a>

                <!-- TOMBOL PELAJARI FITUR (Soft Glow, Color Shift, Bouncing Arrow) -->
                <a href="#features" class="group w-full sm:w-auto px-8 py-4 rounded-full font-bold text-slate-700 bg-white border-2 border-slate-100 hover:border-blue-500/30 hover:bg-blue-50 hover:text-blue-600 transition-all duration-300 hover:scale-105 active:scale-95 hover:shadow-xl hover:shadow-blue-500/10 flex items-center justify-center gap-2">
                    Pelajari Fitur 
                    <svg class="w-4 h-4 group-hover:translate-y-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                </a>

            </div>
        </div>

        <div class="max-w-6xl mx-auto mt-20 relative reveal-on-scroll animate-fade-up delay-200">
            <div class="rounded-2xl md:rounded-[2rem] border-[8px] border-slate-900/5 bg-white shadow-2xl overflow-hidden relative group">
                <!-- Efek Gelap dikit pas di hover biar fokus ke konten -->
                <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/10 transition-colors duration-500 z-10 pointer-events-none"></div>
                
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop" alt="Dashboard Preview" class="w-full h-auto object-cover opacity-90 group-hover:scale-105 transition-transform duration-700">
                
                <div class="absolute -left-6 -bottom-6 bg-white p-4 rounded-2xl shadow-xl border border-slate-100 hidden md:flex items-center gap-4 animate-bounce z-20" style="animation-duration: 3s;">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800">Bimo Ardiansyah</p>
                        <p class="text-xs text-slate-500">Tepat Waktu • 07:21 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- SECTION FITUR (6 FITUR LENGKAP ADMIN & PEGAWAI) -->
    <section id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-12 space-y-32">
            
            <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20 reveal-on-scroll">
                <div class="flex-1 space-y-6">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Privasi & Akurasi dengan Geofencing.</h2>
                    <p class="text-lg text-slate-500 leading-relaxed">Sistem mendeteksi koordinat latitude dan longitude secara otomatis. Pegawai hanya dapat melakukan presensi jika berada dalam radius zona kantor yang telah diatur oleh Admin.</p>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl shadow-blue-500/10 border border-slate-100 relative group cursor-crosshair">
                        <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=2074&auto=format&fit=crop" alt="Maps" class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row-reverse items-center gap-12 lg:gap-20 reveal-on-scroll">
                <div class="flex-1 space-y-6">
                    <div class="w-14 h-14 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Validasi Wajah & Anti-Fraud.</h2>
                    <p class="text-lg text-slate-500 leading-relaxed">Selain deteksi lokasi, pegawai diwajibkan melakukan swafoto (selfie) saat absen masuk dan pulang. Sistem juga mencatat metadata perangkat dan <i>IP Address</i> untuk menghindari manipulasi absen.</p>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl shadow-red-500/10 border border-slate-100 relative group cursor-crosshair">
                        <img src="https://images.unsplash.com/photo-1511367461989-f85a21fda167?q=80&w=2000&auto=format&fit=crop" alt="Selfie Validation" class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20 reveal-on-scroll">
                <div class="flex-1 space-y-6">
                    <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Aturan Jam Kerja Dinamis.</h2>
                    <p class="text-lg text-slate-500 leading-relaxed">Berbeda jadwal setiap divisi? Tidak masalah. Admin dapat mengatur shift pagi, siang, atau malam secara fleksibel beserta batas toleransi keterlambatan untuk masing-masing shift secara spesifik.</p>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl shadow-orange-500/10 border border-slate-100 relative group cursor-crosshair">
                        <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?q=80&w=2068&auto=format&fit=crop" alt="Schedule" class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row-reverse items-center gap-12 lg:gap-20 reveal-on-scroll">
                <div class="flex-1 space-y-6">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-500 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Cek Jadwal & Riwayat Mandiri.</h2>
                    <p class="text-lg text-slate-500 leading-relaxed">Pegawai tidak perlu lagi bertanya jadwal ke Admin. Mereka dapat melihat plotting shift bulanan dan mengecek riwayat kehadiran harian mereka sendiri secara transparan dari dasbor personal.</p>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl shadow-indigo-500/10 border border-slate-100 relative group cursor-crosshair">
                        <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?q=80&w=2000&auto=format&fit=crop" alt="History" class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20 reveal-on-scroll">
                <div class="flex-1 space-y-6">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Laporan Otomatis & Terpusat.</h2>
                    <p class="text-lg text-slate-500 leading-relaxed">Admin dapat memonitor aktivitas presensi secara utuh. Cetak rekapitulasi kehadiran bulanan seluruh pegawai ke dalam format PDF matrik yang rapi hanya dengan satu klik.</p>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl shadow-emerald-500/10 border border-slate-100 relative group cursor-crosshair">
                        <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=2070&auto=format&fit=crop" alt="Analytics" class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row-reverse items-center gap-12 lg:gap-20 reveal-on-scroll">
                <div class="flex-1 space-y-6">
                    <div class="w-14 h-14 bg-teal-50 text-teal-500 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Desain Khusus Smartphone.</h2>
                    <p class="text-lg text-slate-500 leading-relaxed">Antarmuka khusus pegawai didesain dengan konsep <i>Mobile-First</i>. Memberikan pengalaman absen semudah menekan satu tombol, antarmuka ini sangat cocok untuk mobilitas tinggi pegawai di lapangan.</p>
                </div>
                <div class="flex-1 w-full">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl shadow-teal-500/10 border border-slate-100 relative group cursor-crosshair">
                        <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=2000&auto=format&fit=crop" alt="Mobile App" class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-12 px-6 border-t-4 border-blue-500 relative z-10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <img src="{{ asset('logo-bpbd.png') }}" alt="Logo BPBD" class="w-12 h-12 object-contain drop-shadow-md">
                <div>
                    <h2 class="text-white font-bold tracking-wider">BPBD PROVINSI DIY</h2>
                    <p class="text-xs mt-1">Sistem Informasi Manajemen Presensi & Shift Terpadu</p>
                </div>
            </div>
            <div class="text-center md:text-right text-sm">
                <p>&copy; {{ date('Y') }} Badan Penanggulangan Bencana Daerah DIY.</p>
                <p class="mt-1">Jl. Kenari No.14A, Semaki, Umbulharjo, Kota Yogyakarta 55166.</p>
                <p class="mt-2 font-bold text-slate-300 flex items-center justify-center md:justify-end gap-1.5">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    (0274) 555836
                </p>
            </div>
        </div>
    </footer>

    <!-- SCRIPT OBSERVER UNTUK ANIMASI SCROLL -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 10) {
                    navbar.classList.add('shadow-sm', 'bg-white/90');
                    navbar.classList.remove('bg-white/70');
                } else {
                    navbar.classList.remove('shadow-sm', 'bg-white/90');
                    navbar.classList.add('bg-white/70');
                }
            });

            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.15
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-up');
                        entry.target.classList.remove('reveal-on-scroll');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const revealElements = document.querySelectorAll('.reveal-on-scroll');
            revealElements.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>