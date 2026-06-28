@extends('admin.dashboard')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

<div class="p-6 bg-gray-50 min-h-screen">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Zona Presensi</h1>
        <p class="text-sm text-gray-500 mt-1">Atur titik pusat dan radius area absen untuk pegawai BPBD DIY.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-4">
            
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200">
                <div class="mb-2 text-sm font-bold text-gray-700 flex justify-between items-center">
                    <span>1. Tentukan Titik Lokasi</span>
                    <span class="text-xs font-normal text-blue-600">Gunakan fitur pencarian di dalam peta</span>
                </div>
                <div id="map" class="w-full h-[400px] rounded-lg border border-gray-300 z-10 relative"></div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <form id="locationForm" action="{{ route('admin.locations.store') }}" method="POST">
                    @csrf
                    <div id="method-container"></div>
                    
                    <div class="mb-4 text-sm font-bold text-gray-700 flex justify-between items-center">
                        <span id="form-title">2. Simpan Data Zona</span>
                        <button type="button" id="btn-cancel" onclick="cancelEdit()" class="hidden text-xs text-red-500 hover:text-red-700 underline font-bold transition">Batal Edit</button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Nama Zona (Contoh: Kantor Utama / Gudang)</label>
                            <input type="text" id="name" name="name" required class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Latitude</label>
                            <input type="text" id="latitude" name="latitude" required readonly class="w-full p-2 bg-gray-100 border border-gray-300 rounded text-gray-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Longitude</label>
                            <input type="text" id="longitude" name="longitude" required readonly class="w-full p-2 bg-gray-100 border border-gray-300 rounded text-gray-500 cursor-not-allowed">
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Radius Toleransi Absen (Meter)</label>
                            <div class="flex gap-4 items-center">
                                <input type="number" id="radius" name="radius" value="50" min="10" required class="w-32 p-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                                <span class="text-xs text-gray-500">*Radius terlihat sebagai lingkaran biru di peta</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btn-submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow transition">
                        + Tambahkan Zona Presensi
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 self-start">
            <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Daftar Zona Tersimpan</h2>
            
            @if($locations->count() == 0)
                <p class="text-sm text-gray-500 text-center py-4">Belum ada zona presensi yang ditambahkan.</p>
            @else
                <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2">
                    @foreach($locations as $loc)
                        <div class="p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-gray-800">{{ $loc->name }}</h3>
                                
                                <div class="flex gap-2">
                                    <button type="button" onclick="editLocation({{ $loc->id }}, '{{ addslashes($loc->name) }}', {{ $loc->latitude }}, {{ $loc->longitude }}, {{ $loc->radius }})" class="text-orange-500 hover:text-orange-700 bg-orange-50 hover:bg-orange-100 p-1.5 rounded text-xs font-bold transition">
                                        Edit
                                    </button>

                                    <form id="delete-form-{{ $loc->id }}" action="{{ route('admin.locations.destroy', $loc->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $loc->id }})" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-1.5 rounded text-xs font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-xs text-gray-500 space-y-1">
                                <p><span class="font-semibold text-gray-700">Lat:</span> {{ $loc->latitude }}</p>
                                <p><span class="font-semibold text-gray-700">Lng:</span> {{ $loc->longitude }}</p>
                                <p><span class="font-semibold text-gray-700">Radius:</span> {{ $loc->radius }} meter</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Bikin variabel map Global biar bisa diakses fungsi Edit
    var map, marker, radiusCircle;
    var initialLat = -7.8105;
    var initialLng = 110.3629;

    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. SETUP MAP ---
        map = L.map('map').setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        radiusCircle = L.circle([initialLat, initialLng], {
            color: '#2563eb',
            fillColor: '#3b82f6',
            fillOpacity: 0.3,
            radius: 50
        }).addTo(map);

        updateInputs(initialLat, initialLng);

        // --- 2. GEOCODER (Search) ---
        var geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: "Cari nama tempat / jalan..."
        })
        .on('markgeocode', function(e) {
            var latlng = e.geocode.center;
            map.fitBounds(e.geocode.bbox);
            marker.setLatLng(latlng);
            radiusCircle.setLatLng(latlng);
            updateInputs(latlng.lat, latlng.lng);
        })
        .addTo(map);

        // --- 3. EVENT MAP (Drag & Klik) ---
        marker.on('dragend', function (e) {
            var position = marker.getLatLng();
            updateInputs(position.lat, position.lng);
            radiusCircle.setLatLng(position);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            radiusCircle.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        document.getElementById('radius').addEventListener('input', function(e) {
            var newRadius = e.target.value;
            if(newRadius > 0) {
                radiusCircle.setRadius(newRadius);
            }
        });

        // --- 4. SWEETALERT SUKSES ---
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    });

    // Helper update input form
    function updateInputs(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
    }

    // --- 5. FUNGSI EDIT LOKASI ---
    function editLocation(id, name, lat, lng, radius) {
        // Scroll layar ke atas
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Ubah Data Form
        document.getElementById('locationForm').action = "/admin/locations/" + id;
        document.getElementById('method-container').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('name').value = name;
        document.getElementById('radius').value = radius;
        updateInputs(lat, lng);

        // Ubah UI Form
        document.getElementById('form-title').innerText = "2. Edit Data Zona";
        document.getElementById('btn-cancel').classList.remove('hidden');
        
        let btnSubmit = document.getElementById('btn-submit');
        btnSubmit.innerText = "Update Zona Presensi";
        btnSubmit.classList.replace('bg-blue-600', 'bg-orange-500');
        btnSubmit.classList.replace('hover:bg-blue-700', 'hover:bg-orange-600');

        // Map Terbang & Pindah Titik!
        var latlng = [lat, lng];
        marker.setLatLng(latlng);
        radiusCircle.setLatLng(latlng);
        radiusCircle.setRadius(radius);
        map.flyTo(latlng, 17, { duration: 1.5 });
    }

    // --- 6. FUNGSI BATAL EDIT (Kembali ke Mode Tambah) ---
    function cancelEdit() {
        document.getElementById('locationForm').action = "{{ route('admin.locations.store') }}";
        document.getElementById('method-container').innerHTML = '';
        
        document.getElementById('name').value = '';
        document.getElementById('radius').value = '50';
        updateInputs(initialLat, initialLng);

        document.getElementById('form-title').innerText = "2. Simpan Data Zona";
        document.getElementById('btn-cancel').classList.add('hidden');
        
        let btnSubmit = document.getElementById('btn-submit');
        btnSubmit.innerText = "+ Tambahkan Zona Presensi";
        btnSubmit.classList.replace('bg-orange-500', 'bg-blue-600');
        btnSubmit.classList.replace('hover:bg-orange-600', 'hover:bg-blue-700');

        // Map balik ke posisi awal
        var latlng = [initialLat, initialLng];
        marker.setLatLng(latlng);
        radiusCircle.setLatLng(latlng);
        radiusCircle.setRadius(50);
        map.flyTo(latlng, 14, { duration: 1 });
    }

    // --- 7. SWEETALERT KONFIRMASI HAPUS ---
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Zona Presensi?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection