@extends('layouts.admin')
@section('title', 'Tambah Berita Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center text-slate-500 hover:text-blue-600 mb-6 transition-colors font-semibold text-sm group">
        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar Berita
    </a>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-blue-600 rounded-lg text-white">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Publikasi Berita Baru</h3>
                    <p class="text-slate-500 text-xs mt-1">Buat artikel informatif untuk masyarakat NTT.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Judul Berita</label>
                <input type="text" name="judul" 
                       class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-medium text-slate-800" 
                       value="{{ old('judul') }}" 
                       placeholder="Contoh: BAPENDA NTT Luncurkan Sistem Digitalisasi Aset..." required>
                @error('judul') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Isi Konten</label>
                <div class="rounded-2xl overflow-hidden border border-slate-200 focus-within:border-blue-500 transition-colors">
                    <textarea name="konten" id="editor" rows="12" 
                              class="w-full px-5 py-4 bg-slate-50 outline-none transition-colors text-slate-700 leading-relaxed">{{ old('konten') }}</textarea>
                </div>
                @error('konten') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Visual Utama (Gambar)</label>
                
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="flex-1">
                        <label class="flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-slate-300 rounded-3xl cursor-pointer bg-slate-50 hover:bg-blue-50 hover:border-blue-400 transition-all group" id="dropzone">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-slate-500">
                                <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-image text-blue-600"></i>
                                </div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-700">Pilih Gambar</p>
                                <p class="text-[10px] mt-1 italic">JPG, PNG, JPEG (Max. 10MB)</p>
                            </div>
                            <input type="file" name="gambar" id="imgInput" class="hidden" accept="image/*">
                        </label>
                    </div>

                    <div id="previewWrapper" class="hidden flex-1">
                        <p class="text-[10px] font-bold text-blue-600 mb-2 uppercase italic tracking-widest">Pratinjau Gambar:</p>
                        <div class="relative h-56 w-full rounded-3xl overflow-hidden border-2 border-blue-500 shadow-xl shadow-blue-500/10">
                            <img id="newPreview" class="w-full h-full object-cover">
                            <button type="button" id="removeImg" class="absolute top-3 right-3 bg-red-500 text-white w-8 h-8 rounded-full shadow-lg flex items-center justify-center hover:bg-red-700 transition-colors">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-8 border-t border-slate-100">
                <a href="{{ route('admin.berita.index') }}" 
                   class="px-8 py-4 text-xs font-black text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-[0.2em]">
                    Batal
                </a>
                <button type="submit" 
                        class="px-10 py-4 bg-slate-900 hover:bg-blue-600 text-white text-xs font-black rounded-2xl shadow-xl shadow-slate-900/20 transition-all hover:-translate-y-1 active:scale-95 uppercase tracking-[0.2em]">
                    Simpan & Terbitkan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const imgInput = document.getElementById('imgInput');
    const newPreview = document.getElementById('newPreview');
    const previewWrapper = document.getElementById('previewWrapper');
    const dropzone = document.getElementById('dropzone');
    const removeImg = document.getElementById('removeImg');

    imgInput.onchange = evt => {
        const [file] = imgInput.files;
        if (file) {
            newPreview.src = URL.createObjectURL(file);
            previewWrapper.classList.remove('hidden');
            dropzone.classList.add('hidden');
        }
    }

    removeImg.onclick = () => {
        imgInput.value = "";
        previewWrapper.classList.add('hidden');
        dropzone.classList.remove('hidden');
    }
</script>
@endsection