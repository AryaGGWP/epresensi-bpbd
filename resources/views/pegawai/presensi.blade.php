@extends('layouts.pegawai')

@section('title', 'Absen ' . $jenisAbsen . ' - e-Presensi BPBD')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        #map { height: 100%; min-height: 250px; width: 100%; border-radius: 1.5rem; z-index: 10; }
        .video-container { position: relative; width: 100%; overflow: hidden; border-radius: 1.5rem; background: #000; aspect-ratio: 3/4; md:aspect-ratio: 4/3; }
        #webcam { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        #preview { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); display: none; }
    </style>
@endpush

@section('content')
<div class="py-4 md:py-6 space-y-6 max-w-5xl mx-auto mb-20 md:mb-0">
    
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('pegawai.dashboard') }}" class="w-10 h-10 bg-white text-slate-500 rounded-full flex items-center justify-center border border-slate-200 hover:text-orange-600 shadow-sm transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h2 class="text-xl md:text-2xl font-black text-slate-800">Absen {{ $jenisAbsen }}</h2>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">{{ $jadwalHariIni->shift->nama_shift }} ({{ \Carbon\Carbon::parse($jadwalHariIni->shift->jam_masuk)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwalHariIni->shift->jam_pulang)->format('H:i') }})</p>
            </div>
        </div>
    </div>

    <div id="status-box" class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors">
        <div class="flex items-start gap-3">
            <div id="icon-status" class="w-10 h-10 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center shrink-0 mt-1 transition-colors">
                <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </div>
            <div>
                <h3 id="title-status" class="font-bold text-slate-800">Mencari Sinyal GPS...</h3>
                <p id="desc-status" class="text-xs text-slate-500 mt-1">Pastikan GPS / Lokasi di perangkat Anda menyala.</p>
                <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-wider">Jarak ke titik: <span id="jarak-text" class="text-orange-600">- Meter</span></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100 flex flex-col h-full">
            <h3 class="font-bold text-slate-700 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Foto Selfie Bukti Kehadiran
            </h3>
            
            <div class="video-container flex-1 bg-slate-100 relative group">
                <video id="webcam" autoplay playsinline></video>
                <img id="preview">
                <canvas id="canvas" class="hidden"></canvas>
                
                <div class="absolute inset-0 pointer-events-none border-[6px] border-white/20 m-6 rounded-[2rem] group-hover:border-white/40 transition-colors"></div>
            </div>

            <div class="mt-4 flex gap-3">
                <button type="button" id="btn-retake" class="hidden flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3.5 rounded-xl transition-colors">Ulangi Foto</button>
                <button type="button" id="btn-absen" disabled class="flex-1 bg-slate-300 text-slate-500 font-bold py-3.5 rounded-xl cursor-not-allowed transition-all shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Terkunci (Di Luar Radius)
                </button>
            </div>
        </div>

        <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100 flex flex-col h-[400px] md:h-auto">
            <h3 class="font-bold text-slate-700 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Validasi Zona Lokasi
            </h3>
            <div class="flex-1 rounded-[1.5rem] overflow-hidden border border-slate-200 relative p-1 bg-slate-50">
                <div id="map"></div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    // 1. Ambil SEMUA Data Zona dari Database Laravel -> ke Javascript
    const daftarZona = @json($daftarZona);

    let userLat = null;
    let userLng = null;
    let isInRadius = false;
    let watchId = null;

    // 2. Setup Kamera Webcam
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('preview');
    const btnRetake = document.getElementById('btn-retake');
    const btnAbsen = document.getElementById('btn-absen');
    
    let isCameraReady = false; // FLAG KAMERA

    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
            .then(function(stream) {
                video.srcObject = stream;
                video.onloadedmetadata = function(e) {
                    video.play();
                    isCameraReady = true; // Set TRUE kalau nyala
                };
            })
            .catch(function(err) {
                isCameraReady = false;
                Swal.fire('Kamera Error', 'Akses kamera ditolak. Mohon izinkan akses kamera di browser Anda.', 'error');
            });
    }

    // 3. Setup Peta Leaflet (Titik tengah ambil dari zona pertama, zoom out dikit biar keliatan banyak)
    let mapCenterLat = daftarZona.length > 0 ? daftarZona[0].latitude : -7.7956;
    let mapCenterLng = daftarZona.length > 0 ? daftarZona[0].longitude : 110.3695;
    
    const map = L.map('map').setView([mapCenterLat, mapCenterLng], 13); 
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; BPBD DIY'
    }).addTo(map);

    // Bikin Lingkaran Merah untuk SEMUA ZONA
    daftarZona.forEach(zona => {
        L.circle([zona.latitude, zona.longitude], {
            color: '#ea580c',
            fillColor: '#f97316',
            fillOpacity: 0.2,
            radius: zona.radius
        }).addTo(map).bindPopup(`<b>Zona: ${zona.name}</b><br>Radius: ${zona.radius}m`);
    });

    let userMarker = null;

    // 4. Proses GPS Realtime (Hitung jarak ke semua zona)
    if (navigator.geolocation) {
        watchId = navigator.geolocation.watchPosition(updatePosition, handleError, {
            enableHighAccuracy: true, maximumAge: 0, timeout: 10000
        });
    } else {
        Swal.fire('GPS Error', 'Browser tidak mendukung fitur GPS.', 'error');
    }

    function updatePosition(position) {
        userLat = position.coords.latitude;
        userLng = position.coords.longitude;
        
        if (userMarker) map.removeLayer(userMarker);
        
        userMarker = L.marker([userLat, userLng], {
            icon: L.divIcon({
                className: 'custom-div-icon',
                html: "<div class='w-4 h-4 bg-blue-500 border-[3px] border-white rounded-full shadow-lg'></div>",
                iconSize: [16, 16], iconAnchor: [8, 8]
            })
        }).addTo(map);

        // LOGIKA MULTI-ZONE
        let masukZonaMana = null; // Nyimpen nama zona kalau berhasil masuk
        let jarakTerdekat = 9999999; // Nyimpen jarak paling dekat buat ditampilin

        const userLatLng = L.latLng(userLat, userLng);

        daftarZona.forEach(zona => {
            const zonaLatLng = L.latLng(zona.latitude, zona.longitude);
            const distance = Math.round(zonaLatLng.distanceTo(userLatLng));

            // Cek apakah ini jarak yang paling dekat dengan user
            if (distance < jarakTerdekat) {
                jarakTerdekat = distance;
            }

            // Cek apakah user MASUK ke dalam radius zona ini
            if (distance <= zona.radius) {
                masukZonaMana = zona.name; 
            }
        });

        document.getElementById('jarak-text').innerText = jarakTerdekat + " Meter";

        // UPDATE UI BERDASARKAN STATUS MASUK ZONA
        const statusBox = document.getElementById('status-box');
        const iconStatus = document.getElementById('icon-status');
        const titleStatus = document.getElementById('title-status');
        const descStatus = document.getElementById('desc-status');

        if (masukZonaMana !== null) {
            // BERHASIL MASUK KE SALAH SATU ZONA
            isInRadius = true;
            statusBox.className = "bg-emerald-50 p-4 rounded-2xl shadow-sm border border-emerald-200 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors";
            iconStatus.className = "w-10 h-10 bg-emerald-200 text-emerald-600 rounded-full flex items-center justify-center shrink-0 mt-1 transition-colors";
            iconStatus.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`;
            titleStatus.className = "font-bold text-emerald-800";
            titleStatus.innerText = "Sinyal Bagus! Di Zona: " + masukZonaMana; // Nampilin nama zonanya!
            descStatus.className = "text-xs text-emerald-600 mt-1";
            descStatus.innerText = "Posisi Anda sudah valid. Silakan foto selfie untuk absen.";
            
            btnAbsen.disabled = false;
            btnAbsen.className = "flex-1 bg-orange-600 hover:bg-orange-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-orange-500/30 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2";
            btnAbsen.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Jepret & Kirim Absen`;
        } else {
            // DI LUAR SEMUA ZONA
            isInRadius = false;
            statusBox.className = "bg-red-50 p-4 rounded-2xl shadow-sm border border-red-200 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors";
            iconStatus.className = "w-10 h-10 bg-red-200 text-red-600 rounded-full flex items-center justify-center shrink-0 mt-1 transition-colors";
            iconStatus.innerHTML = `<svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`;
            titleStatus.className = "font-bold text-red-800";
            titleStatus.innerText = "Peringatan! Di Luar Semua Zona";
            descStatus.className = "text-xs text-red-600 mt-1";
            descStatus.innerText = "Anda berada di luar area yang diizinkan. Mendekatlah ke titik lokasi.";
            
            btnAbsen.disabled = true;
            btnAbsen.className = "flex-1 bg-slate-300 text-slate-500 font-bold py-3.5 rounded-xl cursor-not-allowed transition-all shadow-sm flex items-center justify-center gap-2";
            btnAbsen.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg> Terkunci (Di Luar Radius)`;
        }
    }

    function handleError(error) {
        let msg = "Gagal mendapatkan lokasi GPS.";
        if (error.code == 1) msg = "Akses GPS ditolak! Tolong izinkan akses lokasi di pengaturan browser Anda.";
        Swal.fire('GPS Terputus', msg, 'warning');
    }
    // 5. Tombol Absen Jepret & Kirim
    btnAbsen.addEventListener('click', function() {

        if (!isCameraReady || !video.srcObject) {
            Swal.fire({
                icon: 'error',
                title: 'Kamera Belum Aktif!',
                text: 'Sistem tidak mendeteksi kamera. Pastikan kamera menyala sebelum melakukan absen!',
                confirmButtonColor: '#ea580c'
            });
            return; 
        }
        
        // Cek juga apakah OS ngasih status 'muted' karena tombol hardware digeser
        const videoTrack = video.srcObject.getVideoTracks()[0];
        if (videoTrack && (videoTrack.muted || videoTrack.readyState === 'ended')) {
            Swal.fire({
                icon: 'error',
                title: 'Kamera Diblokir Sistem!',
                text: 'Tombol penutup (shutter) hardware Anda sedang aktif. Buka dulu cuy!',
                confirmButtonColor: '#ea580c'
            });
            return;
        }
        
        // 1. Matikan tombol biar gak double klik
        btnAbsen.disabled = true;
        btnAbsen.innerHTML = `<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Sedang Mengirim...`;

        // 2. Jepret Muka dari Video ke Canvas
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        // Antisipasi kalau canvas nge-bug dimensinya 0
        if (canvas.width === 0 || canvas.height === 0) {
            Swal.fire('Error', 'Kamera gagal merender gambar. Muat ulang halaman.', 'error');
            resetCamera();
            return;
        }

        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // --- DETEKSI GAMBAR PALSU / PLACEHOLDER (VARIANCE CHECK) ---
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        let totalBrightness = 0;
        let brightnessArray = [];
        
        // Sampling piksel (loncat tiap 40 biar enteng)
        for (let i = 0; i < imageData.length; i += 40) { 
            let r = imageData[i], g = imageData[i+1], b = imageData[i+2];
            let brightness = (r + g + b) / 3; 
            totalBrightness += brightness;
            brightnessArray.push(brightness);
        }

        let numSamples = brightnessArray.length;
        let avgBrightness = totalBrightness / numSamples;

        // Hitung Keragaman Gambar (Variance)
        let sumSquaredDiff = 0;
        for (let j = 0; j < numSamples; j++) {
            sumSquaredDiff += Math.pow(brightnessArray[j] - avgBrightness, 2);
        }
        let variance = sumSquaredDiff / numSamples;

        // Foto muka asli manusia itu variancenya di atas 500. 
        // Gambar abu-abu/logo coret bawaan laptop variancenya di bawah 200.
        // Gelap gulita brightnessnya di bawah 20.
        if (avgBrightness < 20 || variance < 300) {
            Swal.fire({
                icon: 'warning',
                title: 'Wajah Tidak Terdeteksi!',
                text: 'Gambar terlalu gelap atau Anda sedang menutup kamera (shutter). Tolong perlihatkan wajah Anda!',
                confirmButtonColor: '#ea580c'
            });
            resetCamera(); 
            return; // STOP! Tolak absennya.
        }
        // -----------------------------------------------------------

        // 3. Konversi Canvas jadi format gambar teks (Base64)
        const imageBase64 = canvas.toDataURL('image/png');

        // 4. Ubah UI (Freeze muka jadi foto diam)
        video.style.display = 'none';
        preview.src = imageBase64;
        preview.style.display = 'block';

        // 5. Kirim data ke Backend Laravel via AJAX/Fetch API
        fetch('{{ route("pegawai.presensi.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                image: imageBase64,
                lat: userLat,
                lng: userLng
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#ea580c',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = '{{ route("pegawai.dashboard") }}';
                });
            } else {
                Swal.fire('Gagal', data.message, 'error');
                resetCamera();
            }
        })
        .catch(error => {
            console.error(error);
            Swal.fire('Koneksi Error', 'Gagal mengirim data ke server. Pastikan internet stabil!', 'error');
            resetCamera();
        });
    });

    // Fungsi buat balikin kamera kalau gagal absen
    function resetCamera() {
        video.style.display = 'block';
        preview.style.display = 'none';
        btnAbsen.disabled = false;
        btnAbsen.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Jepret & Kirim Absen`;
    }
</script>
@endpush