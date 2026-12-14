@extends('layouts.admin')
@section('title', 'Kelola Berita')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Berita</h2>
            <p class="text-sm text-slate-600 mt-0.5">Artikel dan pengumuman resmi Desa Camplong II.</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="civic-btn-primary shrink-0 self-start sm:self-auto">
            <i class="fas fa-plus text-xs" aria-hidden="true"></i>
            <span>Tambah Berita</span>
        </a>
    </div>

    <div class="civic-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="px-5 py-3.5 w-16">No</th>
                        <th class="px-5 py-3.5">Judul Berita</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($beritas as $key => $b)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 text-xs font-semibold text-slate-500 tabular-nums">
                                {{ method_exists($beritas, 'firstItem') ? $beritas->firstItem() + $key : $key + 1 }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-900">
                                <span class="line-clamp-1">{{ $b->judul }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 tabular-nums">
                                {{ $b->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.berita.edit', $b->id) }}" aria-label="Edit {{ $b->judul }}"
                                        class="civic-btn-secondary w-9 h-9 p-0">
                                        <i class="fas fa-edit text-xs text-blue-700" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.berita.destroy', $b->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $b->judul }}"
                                            class="civic-btn-secondary w-9 h-9 p-0 hover:border-rose-200 hover:bg-rose-50">
                                            <i class="fas fa-trash text-xs text-rose-600" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-16 text-center text-sm text-slate-500">
                                Belum ada berita yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($beritas, 'hasPages') && $beritas->hasPages())
            <div class="px-5 py-4 bg-slate-50 border-t border-slate-200">
                {{ $beritas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
