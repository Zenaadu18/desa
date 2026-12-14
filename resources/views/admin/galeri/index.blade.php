@extends('layouts.admin')
@section('title', 'Kelola Galeri Foto')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 bg-white border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Galeri</h2>
            <p class="text-sm text-gray-500">Kelola foto kegiatan dan konten visual Desa Camplong II</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}" 
           class="inline-flex items-center justify-center px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl transition-all shadow-sm shadow-green-200 gap-2">
            <i class="fas fa-plus text-xs"></i>
            Tambah Foto
        </a>
    </div>

    @if(session('success'))
        <div class="mx-6 mt-6 flex items-center p-4 mb-4 text-green-800 rounded-xl bg-green-50 border border-green-100" role="alert">
            <i class="fas fa-check-circle mr-3"></i>
            <div class="text-sm font-medium">{{ session('success') }}</div>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-400 uppercase bg-gray-50/50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-bold">No</th>
                    <th class="px-6 py-4 font-bold">Preview Foto</th>
                    <th class="px-6 py-4 font-bold">Keterangan Judul</th>
                    <th class="px-6 py-4 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($galeris as $key => $g)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-4 text-gray-500 font-medium">
                        {{ $key + 1 }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="relative w-24 h-16 overflow-hidden rounded-lg border border-gray-200 shadow-sm">
                            <img src="{{ asset('storage/galeri/' . $g->foto) }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                 alt="{{ $g->judul }}">
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-gray-700 font-semibold block">{{ $g->judul }}</span>
                        <span class="text-[10px] text-gray-400 uppercase tracking-wider italic">Diunggah: {{ $g->created_at->format('d/m/Y') }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('admin.galeri.edit', $g->id) }}" 
                               class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm"
                               title="Edit Foto">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            
                            <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST" 
                                  onsubmit="return confirm('Hapus foto ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                        title="Hapus Foto">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-4xl mb-3 opacity-20"></i>
                            <p class="italic text-base">Belum ada koleksi foto di galeri.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($galeris->hasPages())
    <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100">
        {{ $galeris->links() }}
    </div>
    @endif
</div>
@endsection