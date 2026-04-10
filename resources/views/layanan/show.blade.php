@extends('layouts.app')
@section('no-hero')
@endsection

@section('content')
<div class="min-h-screen bg-slate-900 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-8 mb-6 text-white">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold uppercase tracking-wider">{{ $pengajuan->layanan->nama_layanan }}</h1>
                    <p class="text-slate-400 text-sm">Kode Tracking: <span class="text-blue-400 font-mono">{{ $pengajuan->kode_tracking }}</span></p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-full text-xs font-bold uppercase 
                        {{ $pengajuan->status == 'pending' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-green-500/20 text-green-400' }}">
                        {{ $pengajuan->status }}
                    </span>
                    <p class="text-[10px] text-slate-500 mt-2 italic">{{ $pengajuan->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>

            <hr class="border-white/10 my-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($dataForm as $label => $value)
                    @if(!is_array($value))
                    <div class="space-y-1">
                        <label class="text-xs text-slate-400 uppercase font-semibold">{{ str_replace('_', ' ', $label) }}</label>
                        <p class="text-slate-100 font-medium">{{ $value }}</p>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-8 text-white">
            <h2 class="text-lg font-bold mb-6 flex items-center">
                <i class="fas fa-file-pdf mr-2 text-blue-400"></i> Berkas Lampiran
            </h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($pengajuan->lampiran as $file)
                <a href="{{ asset('storage/' . $file->path_file) }}" target="_blank" 
                   class="flex items-center p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all group">
                    <div class="w-12 h-12 bg-blue-600/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-file-download text-blue-400"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase">{{ $file->judul_file }}</p>
                        <p class="text-[10px] text-slate-400 italic underline">Klik untuk lihat file</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('pengajuan.index') }}" class="text-slate-400 hover:text-white text-sm transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Riwayat
            </a>
        </div>
    </div>
</div>
@endsection