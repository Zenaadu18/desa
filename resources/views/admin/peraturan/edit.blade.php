@extends('layouts.admin')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="mb-10 text-center md:text-left">
            <a href="{{ route('admin.peraturan.index') }}" class="text-blue-600 font-black text-[10px] uppercase tracking-widest inline-flex items-center gap-2 mb-4">
                <i class="fas fa-arrow-left"></i> Batal & Kembali
            </a>
            <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic">Edit <span class="text-amber-500">Regulasi</span></h1>
            <p class="text-slate-400 font-bold text-sm">Update data: {{ $peraturan->nomor }}</p>
        </div>

        <form action="{{ route('admin.peraturan.update', $peraturan->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-[2.5rem] p-10 shadow-2xl shadow-slate-200/60 border border-white">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Judul Peraturan</label>
                    <input type="text" name="judul" value="{{ $peraturan->judul }}" required class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Nomor Peraturan</label>
                        <input type="text" name="nomor" value="{{ $peraturan->nomor }}" required class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Tahun</label>
                        <input type="number" name="tahun" value="{{ $peraturan->tahun }}" required class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Jenis Klasifikasi</label>
                    <select name="jenis" class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all">
                        <option value="Undang-Undang" {{ $peraturan->jenis == 'Undang-Undang' ? 'selected' : '' }}>Undang-Undang</option>
                        <option value="Peraturan Pemerintah" {{ $peraturan->jenis == 'Peraturan Pemerintah' ? 'selected' : '' }}>Peraturan Pemerintah</option>
                        <option value="Perda" {{ $peraturan->jenis == 'Perda' ? 'selected' : '' }}>Perda</option>
                        <option value="Pergub" {{ $peraturan->jenis == 'Pergub' ? 'selected' : '' }}>Pergub</option>
                    </select>
                </div>

                <div class="p-6 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">Ganti File PDF (Opsional)</label>
                    <input type="file" name="file_pdf" class="w-full text-sm text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-slate-900 file:text-white hover:file:bg-blue-600 transition-all">
                    <p class="mt-3 text-[9px] font-bold text-slate-400 uppercase tracking-widest italic">
                        <i class="fas fa-info-circle mr-1"></i> File saat ini: <a href="{{ asset('storage/'.$peraturan->file_path) }}" target="_blank" class="text-blue-600 underline">Lihat Dokumen</a>
                    </p>
                </div>

                <button type="submit" class="mt-4 bg-amber-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:bg-slate-900 transition-all shadow-xl shadow-amber-500/20">
                    Simpan Perubahan <i class="fas fa-check-circle ml-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection