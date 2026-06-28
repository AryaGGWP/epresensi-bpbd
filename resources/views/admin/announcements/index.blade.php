@extends('admin.dashboard')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="p-6">
    <div class="max-w-7xl mx-auto mb-6 bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Kelola Pengumuman</h1>
            <p class="text-slate-500">Manajemen informasi dan pengingat untuk pegawai BPBD</p>
        </div>
        <button onclick="bukaModalTambah()" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl font-bold transition-colors shadow-lg shadow-orange-500/30 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Buat Pengumuman Baru
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Judul Pengumuman</th>
                        <th class="px-6 py-4 w-1/2">Isi Pesan</th>
                        <th class="px-6 py-4">Tanggal Dibuat</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($announcements as $index => $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $item->judul }}</td>
                            <td class="px-6 py-4"><p class="line-clamp-2">{{ $item->isi_pesan }}</p></td>
                            <td class="px-6 py-4">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="bukaModalEdit('{{ $item->id }}', '{{ addslashes($item->judul) }}', '{{ addslashes($item->isi_pesan) }}')" class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="konfirmasiHapus(this)" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    <p class="font-medium">Belum ada pengumuman yang disiarkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalPengumuman" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-2xl w-full max-w-lg shadow-2xl mx-4 transform transition-all">
        <h3 id="modalTitle" class="text-xl font-bold text-slate-800 mb-1">Buat Pengumuman Baru</h3>
        <p class="text-sm text-slate-500 mb-5">Pengumuman akan otomatis tampil di dashboard pegawai.</p>
        
        <form id="formPengumuman" action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf
            <div id="method-put"></div> 
            
            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Judul Pengumuman</label>
                <input type="text" id="inputJudul" name="judul" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none" placeholder="Contoh: Apel Pagi Gabungan" required>
            </div>
            <div class="mb-6">
                <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Isi Pesan</label>
                <textarea id="inputIsi" name="isi_pesan" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none resize-none" placeholder="Ketik isi lengkap pengumuman di sini..." required></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="tutupModal()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition-colors">Batal</button>
                <button type="submit" id="btnSubmit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl font-bold transition-colors shadow-lg shadow-orange-500/20">Simpan & Siarkan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalTambah() {
        document.getElementById('modalTitle').innerText = 'Buat Pengumuman Baru';
        document.getElementById('btnSubmit').innerText = 'Simpan & Siarkan';
        document.getElementById('formPengumuman').action = "{{ route('admin.announcements.store') }}";
        document.getElementById('method-put').innerHTML = ''; // Pastikan method POST biasa
        
        document.getElementById('inputJudul').value = '';
        document.getElementById('inputIsi').value = '';
        
        document.getElementById('modalPengumuman').classList.remove('hidden');
    }

    function bukaModalEdit(id, judul, isi) {
        document.getElementById('modalTitle').innerText = 'Edit Pengumuman';
        document.getElementById('btnSubmit').innerText = 'Update Pengumuman';
        document.getElementById('formPengumuman').action = `/admin/announcements/${id}`;
        
        // Suntik method PUT buat Update data ke Laravel
        document.getElementById('method-put').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('inputJudul').value = judul;
        document.getElementById('inputIsi').value = isi;
        
        document.getElementById('modalPengumuman').classList.remove('hidden');
    }

    function tutupModal() {
        document.getElementById('modalPengumuman').classList.add('hidden');
    }

    function konfirmasiHapus(button) {
        Swal.fire({
            title: 'Tarik Pengumuman?',
            text: "Pengumuman ini akan hilang dari dashboard pegawai!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }

    // Notifikasi Sukses SweetAlert
    @if(session('success'))
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 1500,
                customClass: { popup: 'rounded-2xl' }
            });
        }
    @endif
</script>
@endsection