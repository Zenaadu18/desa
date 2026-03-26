@extends('layouts.admin')
@section('title', 'Kelola Berita')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-slate-500 text-sm font-medium">Manajemen konten artikel dan pengumuman BPAD NTT.</p>
    </div>
    <a href="/admin/berita/create" 
       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-600/20 transition-all hover:-translate-y-1 active:scale-95 group">
        <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i>
        TAMBAH BERITA BARU
    </a>
</div>
@if(session('success'))
    <div id="success-alert" class="mb-6 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-2xl shadow-sm animate-bounce-short">
        <div class="flex-shrink-0 w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
            <i class="fas fa-check"></i>
        </div>
        <div class="ml-4">
            <p class="text-sm font-black text-emerald-900 uppercase tracking-widest">Berhasil!</p>
            <p class="text-xs text-emerald-600 font-medium">{{ session('success') }}</p>
        </div>
        <button onclick="document.getElementById('success-alert').remove()" class="ml-auto text-emerald-400 hover:text-emerald-600">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <script>
        // Otomatis hilang dalam 5 detik
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if(alert) alert.style.display = 'none';
        }, 5000);
    </script>
@endif

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">No</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Informasi Berita</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($beritas as $key => $b)
                    <tr class="group hover:bg-blue-50/30 transition-colors">
                        <td class="px-6 py-5">
                            <span class="text-sm font-bold text-slate-400">#{{ $key + 1 }}</span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="text-slate-800 font-bold text-sm line-clamp-1 group-hover:text-blue-600 transition-colors">
                                    {{ $b->judul }}
                                </span>
                                <span class="text-[10px] text-slate-400 mt-1 flex items-center">
                                    <i class="far fa-clock mr-1 text-xs"></i> 
                                    {{ $b->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center justify-end space-x-2">
                                {{-- Tombol Edit --}}
                                <a href="/admin/berita/{{ $b->id }}/edit" 
                                   class="p-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm"
                                   title="Edit Berita">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.berita.destroy', $b->id) }}" 
                                      method="POST" 
                                      class="inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                            title="Hapus Berita">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-folder-open text-slate-300 text-2xl"></i>
                                </div>
                                <p class="text-slate-400 font-medium italic">Belum ada berita yang diterbitkan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($beritas->hasPages())
    <div class="p-6 border-t border-slate-100 bg-slate-50/30">
        {{ $beritas->links() }}
    </div>
    @endif
    
</div>
@endsection