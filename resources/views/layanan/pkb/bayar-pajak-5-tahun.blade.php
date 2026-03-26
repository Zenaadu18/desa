@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER --}}
        <div class="mb-10">
            
            <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Alur Pajak <span class="text-orange-500 italic">5 Tahun</span>
            </h1>
            <div class="flex items-center gap-2 mt-3">
                <div class="h-1.5 w-20 bg-blue-900 rounded-full"></div>
                <div class="h-1.5 w-6 bg-orange-500 rounded-full"></div>
            </div>
        </div>

        {{-- GRID UTAMA: PERSYARATAN & ALUR (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch mb-6">
            {{-- KIRI: GAMBAR ALUR --}}
            <div class="lg:col-span-8 flex flex-col h-full">
                <div class="relative bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-white h-full flex flex-col justify-center overflow-hidden">
                    <div class="absolute top-6 right-6 z-10">
                        <span class="bg-orange-600 text-white text-[9px] font-black px-4 py-2 rounded-lg shadow-lg uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-tools"></i> Wajib Cek Fisik
                        </span>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 flex items-center justify-center h-full">
                        <img src="{{ asset('img/prosedur/5-tahun.png') }}" class="max-w-full h-auto object-contain" alt="Alur 5 Tahun">
                    </div>
                </div>
            </div>

            {{-- KANAN: PERSYARATAN BERKAS --}}
            <div class="lg:col-span-4 flex flex-col h-full">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-xl flex flex-col h-full relative overflow-hidden">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-blue-900 text-white rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-folder-open text-xs"></i>
                        </div>
                        <h3 class="text-[11px] font-black text-blue-900 uppercase tracking-widest">Persyaratan Berkas</h3>
                    </div>
                    
                    <ul class="space-y-6 flex-grow">
                        @php
                            $items = [
                                ['icon' => 'fa-file-signature', 'text' => 'STNK & BPKB Asli'],
                                ['icon' => 'fa-id-card', 'text' => 'Identitas Diri (KTP Asli)'],
                                ['icon' => 'fa-car', 'text' => 'Kendaraan Wajib Hadir'],
                                ['icon' => 'fa-copy', 'text' => 'Fotokopi Berkas (1 Rangkap)'],
                            ];
                        @endphp
                        @foreach($items as $item)
                        <li class="flex items-center gap-4 group">
                            <div class="w-9 h-9 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-all">
                                <i class="fas {{ $item['icon'] }} text-[11px]"></i>
                            </div>
                            <span class="font-bold text-slate-700 text-sm tracking-tight">{{ $item['text'] }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- GRID BAWAH: INFORMASI PENTING & WARNING (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            {{-- INFORMASI PENTING --}}
            <div class="lg:col-span-8 flex flex-col h-full">
                <div class="bg-blue-900 rounded-[2.5rem] p-8 text-white shadow-xl relative overflow-hidden group h-full flex flex-col justify-center">
                    <i class="fas fa-info-circle absolute -right-4 -bottom-4 text-7xl text-white/5"></i>
                    <h3 class="text-[10px] font-black text-orange-400 uppercase tracking-[0.3em] mb-3">Informasi Penting</h3>
                    <p class="text-sm font-medium leading-relaxed italic text-blue-50/90">
                        "Pastikan nomor mesin dan nomor rangka kendaraan dalam kondisi bersih untuk mempermudah proses <span class="text-orange-400 font-bold underline">Cek Fisik</span>. Jika ada perubahan Nomor Polisi, dilanjutkan ke bagian Penulisan BPKB."
                    </p>
                </div>
            </div>

            {{-- WARNING BOX --}}
            <div class="lg:col-span-4 flex flex-col h-full">
                <div class="bg-orange-100 border-2 border-dashed border-orange-200 p-8 rounded-[2.5rem] flex items-center gap-5 h-full">
                    <div class="w-14 h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg rotate-3">
                        <i class="fas fa-copy text-xl"></i>
                    </div>
                    <p class="text-orange-900 text-[11px] font-black uppercase tracking-wider leading-tight">
                        Wajib membawa dokumen asli & fotokopi sebanyak 1x rangkap untuk kelancaran verifikasi.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection