@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="animate-slide-in max-w-6xl mx-auto pb-20 relative px-4">

    {{-- HEADER SECTION --}}
    <div class="mb-12 mt-8 text-center" data-aos="fade-up">
        <div class="flex justify-center items-center gap-3 mb-4">
            <div class="w-10 h-1 bg-blue-900 rounded-full"></div>
            <i class="fas fa-sitemap text-orange-500 text-2xl"></i>
            <div class="w-10 h-1 bg-blue-900 rounded-full"></div>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-blue-900 uppercase tracking-tighter">
            Struktur <span class="text-orange-500">Organisasi</span>
        </h2>
        <p class="text-gray-500 font-bold text-xs uppercase tracking-[0.3em] mt-2">Pemerintah Desa Camplong II</p>
    </div>

    {{-- IMAGE SECTION --}}
    <div class="bg-white p-4 md:p-8 rounded-[2rem] shadow-2xl border border-gray-100" data-aos="zoom-in">
        <div class="overflow-hidden rounded-xl bg-slate-50 flex justify-center items-center p-2 min-h-[300px]">
            @if($struktur)
                {{-- Menampilkan gambar dari database (Path Storage) --}}
                <img 
                    src="{{ asset('storage/' . $struktur->image) }}" 
                    alt="{{ $struktur->title ?? 'Struktur Organisasi' }}" 
                    class="w-full h-auto max-w-5xl object-contain shadow-sm border border-slate-200"
                >
            @else
                {{-- Tampilan jika admin belum upload --}}
                <div class="py-20 text-center">
                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-image text-gray-300 text-4xl"></i>
                    </div>
                    <p class="text-gray-500 font-bold uppercase text-xs tracking-widest">Gambar struktur belum diunggah</p>
                    <p class="text-gray-400 text-[10px] mt-1">Silahkan hubungi admin untuk memperbarui informasi ini.</p>
                </div>
            @endif
        </div>
        
        {{-- KETERANGAN TAMBAHAN --}}
        @if($struktur)
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-slate-100 pt-8">
            <div class="flex items-center gap-4 bg-blue-50 p-4 rounded-2xl">
                <div class="w-10 h-10 bg-blue-900 rounded-full flex items-center justify-center text-white shadow-lg text-xs">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h5 class="text-blue-900 font-black text-[9px] uppercase">Terakhir Diperbarui</h5>
                    <p class="text-gray-600 text-[11px] font-bold">{{ $struktur->updated_at->format('d M Y') }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4 bg-orange-50 p-4 rounded-2xl">
                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white shadow-lg text-xs">
                    <i class="fas fa-file-signature"></i>
                </div>
                <div>
                    <h5 class="text-orange-700 font-black text-[9px] uppercase">Keterangan</h5>
                    <p class="text-gray-600 text-[11px] font-bold">{{ $struktur->title ?? 'Struktur Resmi Desa' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl">
                <div class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center text-white shadow-lg text-xs">
                    <i class="fas fa-expand-arrows-alt"></i>
                </div>
                <div>
                    <h5 class="text-slate-800 font-black text-[9px] uppercase">Mode Tampilan</h5>
                    <p class="text-gray-600 text-[11px] font-bold">Klik kanan untuk simpan</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection