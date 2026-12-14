@extends('layouts.admin')
@section('title', 'Kelola Laporan Warga')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <p class="text-slate-500 text-sm font-medium">Manajemen dan tindak lanjut pengaduan/keluhan dari warga desa.</p>
    </div>
</div>

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">No</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pelapor & Kategori</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Isi Laporan</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($pengaduans as $key => $p)
                    <tr class="group hover:bg-red-50/30 transition-colors">
                        <td class="px-6 py-5">
                            <span class="text-sm font-bold text-slate-400">#{{ $key + 1 }}</span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="text-slate-800 font-bold text-sm">{{ $p->nama_pelapor }}</span>
                                <span class="text-[10px] text-slate-400 mt-1 uppercase">{{ $p->kategori }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="text-slate-800 font-bold text-sm">{{ $p->judul }}</span>
                                <span class="text-[10px] text-slate-400 mt-1 flex items-center">
                                    <i class="far fa-calendar-alt mr-1"></i> 
                                    {{ \Carbon\Carbon::parse($p->tanggal_kejadian)->format('d M Y') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <form action="{{ route('admin.pengaduan.updateStatus', $p->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded-xl px-3 py-1 border-0 focus:ring-0 cursor-pointer
                                    {{ $p->status == 'pending' ? 'bg-orange-100 text-orange-600' : '' }}
                                    {{ $p->status == 'diproses' ? 'bg-blue-100 text-blue-600' : '' }}
                                    {{ $p->status == 'selesai' ? 'bg-emerald-100 text-emerald-600' : '' }}
                                ">
                                    <option value="pending" {{ $p->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diproses" {{ $p->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $p->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.pengaduan.show', $p->id) }}" 
                                   class="p-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <form action="{{ route('admin.pengaduan.destroy', $p->id) }}" method="POST" class="inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            class="btn-delete p-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm"
                                            title="Hapus Laporan">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-inbox text-slate-300 text-2xl"></i>
                                </div>
                                <p class="text-slate-400 font-medium italic">Belum ada laporan dari warga saat ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
