@extends('layouts.admin')
@section('title', 'Edit APBDesa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        
        <div class="mb-8">
            <a href="{{ route('admin.apbdesa.index') }}" class="inline-flex items-center text-blue-600 text-sm font-bold hover:underline mb-4 group">
                <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform"></i> 
                Kembali ke Daftar
            </a>
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Edit Data APBDesa</h1>
            <p class="text-slate-500 text-sm font-medium">Lakukan perubahan pada rincian anggaran tahun {{ $apbdesa->tahun }}.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
            {{-- Action mengarah ke route update dengan parameter ID --}}
            <form action="{{ route('admin.apbdesa.update', $apbdesa->id) }}" method="POST" class="p-8 md:p-12">
                @csrf
                @method('PUT') {{-- PENTING: Untuk proses Update di Laravel --}}

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- Tahun --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Tahun Anggaran</label>
                        <input type="number" name="tahun" value="{{ old('tahun', $apbdesa->tahun) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    {{-- Jenis --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Jenis Anggaran</label>
                        <select name="jenis" required
                                class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="pendapatan" {{ $apbdesa->jenis == 'pendapatan' ? 'selected' : '' }}>PENDAPATAN</option>
                            <option value="belanja" {{ $apbdesa->jenis == 'belanja' ? 'selected' : '' }}>BELANJA</option>
                        </select>
                    </div>

                    {{-- Kategori --}}
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $apbdesa->kategori) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    {{-- Rincian --}}
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Rincian Anggaran</label>
                        <textarea name="rincian" rows="3" required
                                  class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">{{ old('rincian', $apbdesa->rincian) }}</textarea>
                    </div>

                    {{-- Anggaran --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Nilai Anggaran (Rp)</label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</div>
                            <input type="number" name="anggaran" value="{{ old('anggaran', $apbdesa->anggaran) }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                    </div>

                    {{-- Realisasi --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Realisasi (Rp)</label>
                        <div class="relative group">
                            <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</div>
                            <input type="number" name="realisasi" value="{{ old('realisasi', $apbdesa->realisasi) }}" required
                                   class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                    </div>

                </div>

                {{-- Action Buttons --}}
                <div class="mt-10 flex flex-col md:flex-row gap-4">
                    <button type="submit" 
                            class="flex-1 bg-blue-600 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-xl shadow-blue-600/20 hover:bg-blue-700 hover:shadow-blue-600/40 transition-all active:scale-[0.98]">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.apbdesa.index') }}" 
                       class="flex-1 bg-slate-100 text-slate-500 font-black uppercase tracking-widest py-4 rounded-2xl hover:bg-slate-200 transition-all text-center flex items-center justify-center">
                        Batalkan
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection