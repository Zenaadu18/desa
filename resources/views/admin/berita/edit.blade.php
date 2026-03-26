@extends('layouts.admin')
@section('title', 'Edit Berita')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center text-slate-500 hover:text-blue-600 mb-6 transition-colors font-semibold text-sm">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Berita
    </a>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-xl font-bold text-slate-800">Formulir Perubahan Data</h3>
            <p class="text-slate-500 text-xs mt-1">Pastikan informasi berita sudah akurat sebelum melakukan pemutakhiran.</p>
        </div>

        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Judul Berita</label>
                <input type="text" name="judul" 
                       class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-medium text-slate-800" 
                       value="{{ old('judul', $berita->judul) }}" 
                       placeholder="Masukkan judul berita yang menarik..." required>
                @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Isi Konten</label>
                <div class="rounded-2xl overflow-hidden border border-slate-200">
                    <textarea name="konten" id="editor" rows="12" 
                              class="w-full px-5 py-4 bg-slate-50 outline-none focus:bg-white transition-colors text-slate-700 leading-relaxed">{{ old('konten', $berita->konten) }}</textarea>
                </div>
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Visual Utama (Gambar)</label>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    @if($berita->gambar)
                    <div class="relative group">
                        <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Gambar Saat Ini:</p>
                        <div class="relative h-48 w-full rounded-2xl overflow-hidden border-2 border-slate-100">
                            <img src="{{ asset('storage/berita/' . $berita->gambar) }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="text-white text-xs font-bold px-3 py-1 border border-white rounded-full">Gambar Aktif</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="space-y-3">
                        <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Ganti Gambar:</p>
                        <label class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-slate-300 rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 hover:border-blue-400 transition-all" id="dropzone">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-slate-500">
                                <i class="fas fa-cloud-upload-alt text-3xl mb-3"></i>
                                <p class="text-xs font-bold">Pilih file baru</p>
                                <p class="text-[10px] mt-1 italic">JPG, PNG atau JPEG (Max. 2MB)</p>
                            </div>
                            <input type="file" name="gambar" id="imgInput" class="hidden" accept="image/*">
                        </label>
                        <div id="newPreviewContainer" class="hidden">
                            <p class="text-[10px] font-bold text-blue-600 mb-2 uppercase italic">Preview Gambar Baru:</p>
                            <img id="newPreview" class="h-32 w-full object-cover rounded-xl border-2 border-blue-500 shadow-lg shadow-blue-500/10">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.berita.index') }}" 
                   class="px-8 py-4 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors uppercase tracking-widest">
                    Batal
                </a>
                <button type="submit" 
                        class="px-10 py-4 bg-blue-600 hover:bg-blue-900 text-white text-sm font-black rounded-2xl shadow-xl shadow-blue-600/20 transition-all active:scale-95 uppercase tracking-widest">
                    Update Berita
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Preview Gambar Baru secara Real-time
    const imgInput = document.getElementById('imgInput');
    const newPreview = document.getElementById('newPreview');
    const newPreviewContainer = document.getElementById('newPreviewContainer');
    const dropzone = document.getElementById('dropzone');

    imgInput.onchange = evt => {
        const [file] = imgInput.files;
        if (file) {
            newPreview.src = URL.createObjectURL(file);
            newPreviewContainer.classList.remove('hidden');
            dropzone.classList.add('hidden'); // Sembunyikan dropzone saat file terpilih
        }
    }
</script>
@endsection     