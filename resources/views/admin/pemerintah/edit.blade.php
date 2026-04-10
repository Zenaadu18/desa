@extends('layouts.admin')
@section('title', 'Edit Perangkat Desa')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="mb-10">
            <a href="{{ route('admin.pemerintah.index') }}" class="text-amber-600 font-black text-[10px] uppercase tracking-[0.2em] flex items-center gap-2 mb-4 hover:gap-3 transition-all">
                <i class="fas fa-arrow-left"></i> Batalkan Perubahan
            </a>
            <h1 class="text-3xl font-[900] text-slate-900 uppercase italic tracking-tighter">Edit <span class="text-amber-500">Personel</span></h1>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white p-8 md:p-12">
            <form action="{{ route('admin.pemerintah.update', $official->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $official->name }}" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-amber-500 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jabatan</label>
                        <input type="text" name="position" value="{{ $official->position }}" required class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-amber-500 transition-all">
                    </div>
                </div>

                {{-- Update Foto --}}
                <div class="space-y-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Update Foto (Kosongkan jika tidak diganti)</label>
                    <div class="flex items-center gap-6 p-6 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-slate-200 rounded-2xl overflow-hidden">
                            <img src="{{ $official->photo_url }}" id="image-preview" class="w-full h-full object-cover">
                        </div>
                        <input type="file" name="photo" id="photo-input" class="text-xs font-bold text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-amber-500 file:text-white hover:file:bg-slate-900 transition-all">
                    </div>
                </div>

                <div class="flex items-center gap-3 p-4 bg-amber-50 rounded-2xl">
                    <input type="checkbox" name="is_active" {{ $official->is_active ? 'checked' : '' }} class="w-5 h-5 text-amber-500 rounded-lg border-none focus:ring-0">
                    <label class="text-[10px] font-black text-amber-900 uppercase tracking-widest">Tampilkan di Website Utama</label>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-amber-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] transition-all shadow-xl shadow-slate-200">
                    Perbarui Data Personel
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('photo-input').onchange = evt => {
        const [file] = document.getElementById('photo-input').files
        if (file) {
            document.getElementById('image-preview').src = URL.createObjectURL(file)
        }
    }
</script>
@endsection