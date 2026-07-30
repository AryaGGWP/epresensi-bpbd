@extends('admin.dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Data Pegawai</h2>
            <p class="text-slate-500 mt-1">Kelola data seluruh pegawai BPBD DIY.</p>
        </div>
        
        <a href="{{ route('admin.pegawai.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all inline-flex items-center gap-2 text-sm shadow-md shadow-blue-500/30 hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Pegawai
        </a>
    </div>

    <!-- JURUS PAMUNGKAS: Pake tinggi presisi (calc) dan flex-col -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-lg overflow-hidden flex flex-col" style="height: calc(100vh - 160px);">
        
        <!-- BAGIAN ATAS: Search Bar (Tetap alias flex-none) -->
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/80 flex-none flex justify-between items-center">
            <form action="{{ url('/admin/pegawai') }}" method="GET" class="w-full md:w-1/3 relative">
                <svg class="w-5 h-5 absolute left-3.5 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIK pegawai..." class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors text-sm font-medium text-slate-700 bg-white shadow-sm">
                @if(request('search'))
                    <a href="{{ url('/admin/pegawai') }}" class="absolute right-3 top-2.5 text-slate-400 hover:text-red-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </form>
            <div class="hidden md:block text-xs font-bold text-slate-400">
                Total: {{ $pegawais->total() }} Pegawai
            </div>
        </div>

        <!-- BAGIAN TENGAH: Tabel yang Ngisi Sisa Ruang (flex-1) dan Bisa Di-Scroll -->
        <div class="flex-1 overflow-auto bg-white">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-500 sticky top-0 z-20 shadow-sm border-b border-slate-200">
                    <tr>
                        <th class="p-4 px-6 font-bold uppercase tracking-wider text-xs">Nama Lengkap</th>
                        <th class="p-4 px-6 font-bold uppercase tracking-wider text-xs">NIK</th>
                        <th class="p-4 px-6 font-bold uppercase tracking-wider text-xs">No HP</th>
                        <th class="p-4 px-6 font-bold uppercase tracking-wider text-xs text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pegawais as $pegawai)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="p-4 px-6 font-bold text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm shrink-0 border border-blue-100">
                                    {{ substr($pegawai->nama, 0, 1) }}
                                </div>
                                {{ $pegawai->nama }}
                            </div>
                        </td>
                        <td class="p-4 px-6 text-slate-500 font-medium">{{ $pegawai->nik }}</td>
                        <td class="p-4 px-6 text-slate-500">{{ $pegawai->no_hp }}</td>
                        <td class="p-4 px-6 flex items-center justify-center gap-3">
                            
                            <!-- TOMBOL WA API -->
                           @php
                                $nomor_wa = '62' . ltrim($pegawai->no_hp, '0');
                                $pesan_wa = "Halo *" . $pegawai->nama . "*,\n\n"
                                        . "Berikut adalah informasi kredensial untuk akses akun e-Presensi BPBD Anda:\n\n"
                                        . "👤 Username (NIK) : *" . $pegawai->nik . "*\n"
                                        . "🔑 Password : *[password baru/saat ini]*\n\n"
                                        . "Silakan gunakan data di atas untuk login ke dalam sistem.\n"
                                        . "Terima kasih dan selamat bertugas!";
                            @endphp
                           <a href="https://api.whatsapp.com/send?phone={{ $nomor_wa }}&text={{ urlencode($pesan_wa) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg font-bold transition-colors flex items-center gap-1.5 text-xs" title="Kirim Notif WA">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.387 0 12.032c0 2.128.552 4.2 1.602 6.034L.25 24l6.09-1.597A11.967 11.967 0 0012.031 24c6.645 0 12.028-5.387 12.028-12.032S18.677 0 12.031 0zm-1.8 17.5c-3.1 0-5.7-2.6-5.7-5.7s2.6-5.7 5.7-5.7 5.7 2.6 5.7 5.7-2.6 5.7-5.7 5.7zm2.9-7.1c-.2-.1-1.1-.5-1.3-.6-.2-.1-.3-.1-.4.1-.1.2-.5.6-.6.7-.1.1-.2.2-.4.1-.2-.1-.8-.3-1.5-.9-.5-.4-.9-.9-1-1.1-.1-.2 0-.3.1-.4.1-.1.2-.2.3-.3.1-.1.1-.2.2-.3s.1-.2.1-.4c-.1-.2-.4-1.1-.5-1.5-.1-.4-.3-.3-.4-.3h-.3c-.1 0-.3 0-.5.2-.2.2-.8.8-.8 1.9s.8 2.2.9 2.4c.1.2 1.6 2.5 3.9 3.5 1.6.7 2.2.8 3 .7.8-.1 1.1-.5 1.3-.9.1-.5.1-.9.1-1z"/></svg>
                                WA
                            </a>
                            
                            <a href="{{ route('admin.pegawai.edit', $pegawai->id) }}" class="text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg font-bold transition-colors flex items-center gap-1.5 text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit
                            </a>
                            
                            <form action="{{ route('admin.pegawai.destroy', $pegawai->id) }}" method="POST" id="delete-form-{{ $pegawai->id }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete('{{ $pegawai->id }}', '{{ addslashes($pegawai->nama) }}')" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg font-bold transition-colors flex items-center gap-1.5 text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-10 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <p class="font-medium text-slate-500">Pegawai tidak ditemukan.</p>
                                @if(request('search'))
                                    <a href="{{ url('/admin/pegawai') }}" class="mt-3 text-blue-500 hover:underline text-sm font-bold">Reset Pencarian</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- BAGIAN BAWAH: Pagination (Tetap di bawah alias flex-none) -->
        @if($pegawais->hasPages())
        <div class="px-6 py-3 border-t border-slate-100 bg-white flex-none">
            {{ $pegawais->links('pagination::tailwind') }}
        </div>
        @endif
    </div>

    <script>
        function confirmDelete(id, nama) {
            Swal.fire({
                title: 'Hapus Data?',
                text: "Yakin mau hapus data " + nama + "? Tindakan ini nggak bisa dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#94a3b8', 
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl shadow-2xl',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold',
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                timer: 2500,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-3xl shadow-xl'
                }
            });
        @endif
    </script>
@endsection