@extends('admin.dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Data Pegawai</h2>
            <p class="text-slate-500 mt-1">Kelola data seluruh pegawai BPBD DIY.</p>
        </div>
        
        <a href="{{ route('admin.pegawai.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all inline-flex items-center gap-2 text-sm shadow-md shadow-blue-500/30 hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Pegawai
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-transparent shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 flex flex-col">
        
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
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

        <div class="overflow-x-auto overflow-y-auto max-h-[55vh]">
            <table class="w-full text-left text-sm whitespace-nowrap relative">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 sticky top-0 z-20 shadow-sm">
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

        @if($pegawais->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-white">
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