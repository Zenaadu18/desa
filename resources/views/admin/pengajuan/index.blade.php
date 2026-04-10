@extends('layouts.admin')

@section('title', 'Daftar Pengajuan Warga')

@section('content')
<div class="p-6 bg-slate-50 min-h-screen">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Permohonan Masuk</h1>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">Kelola dan proses pengajuan surat dari warga Desa</p>
        </div>
        <div class="px-4 py-2 bg-white rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Total Pengajuan</span>
            <span class="text-lg font-bold text-blue-600">{{ $pengajuanMasuk->total() }}</span>
        </div>
    </div>

    {{-- Tabel Pengajuan --}}
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">Pemohon</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">Jenis Layanan</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">Tgl Pengajuan</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 text-center">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($pengajuanMasuk as $item)
                    <tr class="hover:bg-blue-50/30 transition-all group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500 font-bold group-hover:bg-blue-600 group-hover:text-white transition-all">
                                    {{ substr($item->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-800">{{ $item->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-black uppercase">NIK: {{ $item->user->nik }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-black uppercase tracking-wider border border-blue-100">
                                {{ $item->layanan->nama_layanan ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-600">
                            {{ $item->created_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($item->status == 'pending')
                                <span class="px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-[9px] font-black uppercase tracking-widest animate-pulse">Pending</span>
                            @elseif($item->status == 'proses')
                                <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-[9px] font-black uppercase tracking-widest">Diproses</span>
                            @elseif($item->status == 'selesai')
                                <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-[9px] font-black uppercase tracking-widest">Selesai</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-[9px] font-black uppercase tracking-widest">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-md active:scale-95">
                                <i class="fas fa-search-plus"></i> Periksa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-4 text-slate-200">
                                    <i class="fas fa-folder-open text-3xl"></i>
                                </div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Belum ada permohonan masuk</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($pengajuanMasuk->hasPages())
        <div class="p-6 bg-slate-50/50 border-t border-slate-100">
            {{ $pengajuanMasuk->links() }}
        </div>
        @endif
    </div>
</div>
@endsection