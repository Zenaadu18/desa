@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-20 pb-44 px-6 text-center text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="relative z-10">
            <h1 class="text-4xl font-[900] uppercase italic tracking-tighter">Layanan Mandiri</h1>
            <p class="text-blue-300 mt-2 text-[10px] font-bold uppercase tracking-[0.3em]">Monitor Pengajuan Surat • Desa Camplong II</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 -mt-32 relative z-20">
        {{-- Statistik Singkat / Welcome Card --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-blue-900/5 border border-slate-50 flex items-center gap-5">
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-user-circle text-2xl"></i>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase text-slate-400">Profil Warga</h4>
                    <p class="text-sm font-bold text-blue-900 truncate">{{ Auth::user()->name }}</p>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-blue-900/5 border border-slate-50 flex items-center gap-5">
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase text-slate-400">Total Pengajuan</h4>
                    <p class="text-sm font-bold text-blue-900">{{ $riwayat->count() }} Surat</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-blue-900/5 border border-slate-50 flex items-center gap-5">
                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center text-green-600">
                    <i class="fas fa-check-double text-2xl"></i>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase text-slate-400">Status Akun</h4>
                    <p class="text-sm font-bold text-blue-900 italic">Terverifikasi</p>
                </div>
            </div>
        </div>

        {{-- Tabel Riwayat --}}
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-blue-900/10 overflow-hidden border border-slate-50">
            <div class="p-10 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-blue-900 font-black uppercase text-lg italic">Riwayat Permohonan</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Daftar surat yang pernah Anda ajukan</p>
                </div>
                <a href="{{ route('layanan.daftar') }}" class="bg-orange-500 text-white px-8 py-3 rounded-2xl font-black uppercase italic text-xs shadow-lg shadow-orange-500/30 hover:scale-105 transition-all text-center">
                    + Buat Pengajuan Baru
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-10 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Tanggal</th>
                            <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Kode Tracking</th>
                            <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Jenis Layanan</th>
                            <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Status</th>
                            <th class="px-10 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($riwayat as $item)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="px-10 py-6">
                                <p class="text-sm font-bold text-blue-900">{{ $item->created_at->format('d/m/Y') }}</p>
                                <p class="text-[10px] text-slate-400 font-medium">{{ $item->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-xs font-black text-slate-600 bg-slate-100 px-3 py-1 rounded-lg">#{{ $item->kode_tracking ?? $item->id }}</span>
                            </td>
                            <td class="px-6 py-6">
                                <p class="text-sm font-black text-blue-900 uppercase italic">{{ $item->layanan->nama_layanan }}</p>
                            </td>
                            <td class="px-6 py-6 text-center">
                                @php
                                    $statusColor = [
                                        'pending' => 'bg-amber-100 text-amber-600 border-amber-200',
                                        'proses'  => 'bg-blue-100 text-blue-600 border-blue-200',
                                        'selesai' => 'bg-green-100 text-green-600 border-green-200',
                                        'ditolak' => 'bg-red-100 text-red-600 border-red-200'
                                    ];
                                @endphp
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase border {{ $statusColor[$item->status] ?? 'bg-slate-100' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <a href="{{ route('pengajuan.show', $item->id) }}" class="text-blue-900 hover:text-orange-500 transition-colors">
                                    <i class="fas fa-arrow-right text-xl"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-10 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-4 text-slate-300">
                                        <i class="fas fa-folder-open text-3xl"></i>
                                    </div>
                                    <h4 class="text-blue-900 font-black uppercase italic">Belum Ada Riwayat</h4>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">Silakan ajukan surat pertama Anda melalui menu layanan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection