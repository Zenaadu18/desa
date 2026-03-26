@extends('layouts.admin')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="mb-10">
            <a href="{{ route('admin.peraturan.index') }}" class="text-blue-600 font-black text-[10px] uppercase tracking-widest flex items-center gap-2 mb-4 hover:gap-4 transition-all">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
            <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic">Tambah <span class="text-blue-600">Peraturan</span></h1>
        </div>

        <form action="{{ route('admin.peraturan.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-[2.5rem] p-10 shadow-2xl shadow-slate-200/60 border border-white">
            @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Judul Peraturan</label>
                    <input type="text" name="judul" required class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all" placeholder="Masukkan judul lengkap...">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Nomor Peraturan</label>
                        <input type="text" name="nomor" required class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all" placeholder="Contoh: Perda No. 1/2024">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Tahun</label>
                        <input type="number" name="tahun" required class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all" value="{{ date('2026') }}">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Jenis Klasifikasi</label>
                    <select name="jenis" class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all">
                        <option value="Undang-Undang">Undang-Undang</option>
                        <option value="Peraturan Pemerintah">Peraturan Pemerintah</option>
                        <option value="Perda">Perda</option>
                        <option value="Pergub">Pergub</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Dokumen PDF (Maks. 10MB)</label>
                    <input type="file" name="file_pdf" required class="w-full text-sm text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-all">
                </div>

                <button type="submit" class="mt-4 bg-slate-900 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/20">
                    Terbitkan Peraturan <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection