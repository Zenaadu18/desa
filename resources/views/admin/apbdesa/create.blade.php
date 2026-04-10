@extends('layouts.admin')
@section('title', 'Tambah APBDesa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        
        <div class="mb-8">
            <a href="{{ route('admin.apbdesa.index') }}" class="text-blue-600 text-sm font-bold hover:underline mb-2 inline-block">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
            </a>
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Tambah Anggaran APBDesa</h1>
            <p class="text-slate-500 text-sm">Input rincian anggaran baru untuk laporan transparansi desa.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
            <form action="{{ route('admin.apbdesa.store') }}" method="POST" class="p-8 md:p-12">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- Tahun --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Tahun Anggaran</label>
                        <input type="number" name="tahun" value="2026" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    {{-- Jenis --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Jenis Anggaran</label>
                        <select name="jenis" required
                                class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="pendapatan">PENDAPATAN</option>
                            <option value="belanja">BELANJA</option>
                        </select>
                    </div>

                    {{-- Kategori --}}
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Kategori</label>
                        <input type="text" name="kategori" placeholder="Contoh: Dana Desa, Bidang Pembangunan, dll" required
                               class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    {{-- Rincian --}}
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Rincian Anggaran</label>
                        <textarea name="rincian" rows="2" required placeholder="Tulis rincian spesifik di sini..."
                                  class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all"></textarea>
                    </div>

                    {{-- Anggaran --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Nilai Anggaran (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="number" name="anggaran" required
                                   class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                    </div>

                    {{-- Realisasi --}}
                    <div class="col-span-1">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Realisasi (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="number" name="realisasi" value="0" required
                                   class="w-full bg-slate-50 border-none rounded-2xl pl-12 pr-5 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                    </div>

                </div>

                {{-- Action Buttons --}}
                <div class="mt-10 flex flex-col md:flex-row gap-4">
                    <button type="submit" 
                            class="flex-1 bg-blue-600 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-xl shadow-blue-600/20 hover:bg-blue-700 transition-all active:scale-[0.98]">
                        Simpan Anggaran
                    </button>
                    <a href="{{ route('admin.apbdesa.index') }}" 
                       class="flex-1 bg-slate-100 text-slate-500 font-black uppercase tracking-widest py-4 rounded-2xl hover:bg-slate-200 transition-all text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection