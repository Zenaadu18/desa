@extends('layouts.admin')

@section('title', 'Edit Galeri Foto')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Edit Data Galeri</h2>
            <p class="text-sm text-gray-500">Perbarui informasi atau ganti visual aset galeri</p>
        </div>
        <a href="{{ route('admin.galeri.index') }}" class="flex items-center text-sm font-medium text-gray-600 hover:text-blue-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-8">
                <div>
                    <label for="judul" class="block text-sm font-bold text-gray-700 mb-2">Keterangan / Judul Foto</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $galeri->judul) }}" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" 
                           placeholder="Masukkan keterangan foto..." required>
                    @error('judul')
                        <p class="mt-2 text-xs text-red-500 font-medium italic"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Foto Saat Ini</label>
                        <div class="relative group aspect-video rounded-2xl overflow-hidden border-4 border-gray-50 shadow-sm">
                            <img src="{{ asset('storage/galeri/' . $galeri->foto) }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                            <span class="absolute bottom-3 left-3 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold text-gray-600 shadow-sm uppercase">Active Image</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Ganti Foto (Opsional)</label>
                        <div class="relative group h-full">
                            <input type="file" name="foto" id="foto" accept="image/*"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" 
                                   onchange="previewEditImage(event)">
                            <div id="dropzone" class="border-2 border-dashed border-gray-200 group-hover:border-blue-400 rounded-2xl p-6 transition-all bg-gray-50 flex flex-col items-center justify-center text-center h-full min-h-[160px]">
                                <div id="edit-placeholder">
                                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm mb-3 mx-auto text-blue-900 transition-transform group-hover:rotate-12">
                                        <i class="fas fa-image text-xl"></i>
                                    </div>
                                    <p class="text-xs font-semibold text-gray-500">Klik untuk ganti</p>
                                    <p class="text-[10px] text-gray-400 mt-1">Kosongkan jika tidak diganti</p>
                                </div>
                                <div id="edit-preview-container" class="hidden w-full h-full flex-col items-center">
                                    <img id="edit-output-image" class="w-full h-32 object-cover rounded-lg shadow-sm border-2 border-white">
                                    <p class="mt-2 text-[10px] text-blue-600 font-bold bg-blue-100 px-2 py-0.5 rounded-full uppercase tracking-widest">New Preview</p>
                                </div>
                            </div>
                        </div>
                        @error('foto')
                            <p class="mt-2 text-xs text-red-500 font-medium italic"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-gray-50 flex items-center gap-4">
                <button type="submit" class="flex-1 md:flex-none px-10 py-3 bg-blue-900 hover:bg-blue-800 text-white font-bold rounded-xl shadow-lg shadow-blue-900/20 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="fas fa-sync-alt"></i>
                    Update Data Galeri
                </button>
                <a href="{{ route('admin.galeri.index') }}" class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-all text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewEditImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('edit-output-image');
            var placeholder = document.getElementById('edit-placeholder');
            var container = document.getElementById('edit-preview-container');
            var dropzone = document.getElementById('dropzone');
            
            output.src = reader.result;
            placeholder.classList.add('hidden');
            container.classList.remove('hidden');
            container.classList.add('flex');
            dropzone.classList.add('bg-blue-50/50');
            dropzone.classList.remove('border-dashed');
            dropzone.classList.add('border-solid', 'border-blue-400');
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection