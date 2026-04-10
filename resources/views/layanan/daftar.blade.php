@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 max-w-4xl mx-auto">
            <span class="text-orange-400 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Portal Pelayanan Mandiri</span>
            <h1 class="text-4xl md:text-6xl font-[900] uppercase italic tracking-tighter">Pilih Jenis Layanan</h1>
            <p class="text-blue-300 mt-6 text-xs md:text-sm font-bold uppercase tracking-[0.2em] opacity-80 leading-relaxed">
                Silakan pilih jenis dokumen yang ingin Anda urus. <br>
                Pastikan Anda telah menyiapkan dokumen persyaratan dalam format digital (Scan/Foto).
            </p>
        </div>
    </div>

    {{-- Menu Grid --}}
    <div class="max-w-6xl mx-auto px-6 -mt-32 relative z-30">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @forelse($layanans as $l)
                <div class="group bg-white rounded-[3rem] p-10 shadow-2xl shadow-blue-900/5 border border-white hover:border-blue-900/20 transition-all hover:-translate-y-2 flex flex-col h-full">
                    {{-- Icon Berdasarkan Slug --}}
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-blue-900 mb-8 group-hover:bg-blue-900 group-hover:text-white transition-colors shadow-sm">
                        @if($l->slug == 'skck')
                            <i class="fas fa-shield-alt text-2xl"></i>
                        @elseif($l->slug == 'akta')
                            <i class="fas fa-file-medical text-2xl"></i>
                        @elseif($l->slug == 'ktp-kk')
                            <i class="fas fa-id-card text-2xl"></i>
                        @else
                            <i class="fas fa-file-alt text-2xl"></i>
                        @endif
                    </div>

                    <h3 class="text-blue-900 font-black uppercase text-lg italic leading-tight mb-4">
                        {{ $l->nama_layanan }}
                    </h3>
                    
                    <p class="text-slate-400 text-[11px] font-bold uppercase leading-relaxed mb-8 flex-grow">
                        {{ $l->deskripsi ?? 'Ajukan permohonan surat pengantar dan dokumen kependudukan secara online dengan cepat.' }}
                    </p>

                    <div class="pt-6 border-t border-slate-50">
                        <a href="{{ route('pengajuan.create', $l->slug) }}" class="inline-flex items-center gap-3 text-orange-500 font-black uppercase italic text-[10px] tracking-widest group-hover:gap-5 transition-all">
                            Mulai Pengajuan <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-[3rem] p-20 text-center shadow-xl">
                    <i class="fas fa-box-open text-slate-200 text-6xl mb-6"></i>
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-sm">Belum ada layanan yang tersedia saat ini.</p>
                </div>
            @endforelse

        </div>

        {{-- Info Box Bawah --}}
        <div class="mt-20 bg-blue-900 rounded-[3.5rem] p-10 md:p-16 text-white relative overflow-hidden shadow-2xl shadow-blue-900/40">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>
            
            <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h4 class="text-2xl font-black uppercase italic mb-4">Butuh Bantuan Teknis?</h4>
                    <p class="text-blue-200 text-xs font-bold uppercase tracking-wider leading-loose opacity-80">
                        Jika Anda mengalami kendala saat mengisi formulir atau sistem tidak mengenali NIK Anda, silakan hubungi petugas admin di kantor desa atau melalui WhatsApp resmi kami.
                    </p>
                </div>
                <div class="flex md:justify-end">
                    <a href="{{ route('layanan.lapor') }}" class="bg-orange-500 hover:bg-white hover:text-blue-900 text-white px-10 py-5 rounded-2xl font-[900] uppercase italic text-xs tracking-[0.2em] transition-all shadow-xl shadow-orange-500/20">
                        Pusat Bantuan <i class="fas fa-headset ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection