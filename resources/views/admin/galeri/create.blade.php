@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Upload Foto Baru</h2>
            <p class="text-sm text-gray-500">Tambahkan konten visual baru ke dalam galeri Desa Camplong II</p>
        </div>
        <a href="{{ route('admin.galeri.index') }}" class="flex items-center text-sm font-medium text-gray-600 hover:text-blue-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label for="judul" class="block text-sm font-bold text-gray-700 mb-2">Judul atau Keterangan Foto</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul') }}" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all placeholder:text-gray-300" 
                           placeholder="Contoh: Rapat Koordinasi Aset Daerah 2026" required>
                    @error('judul')
                        <p class="mt-2 text-xs text-red-500 font-medium"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih File Gambar</label>
                    <div class="relative group">
                        <input type="file" name="foto" id="foto" accept="image/*"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required
                               onchange="previewImage(event)">
                        <div class="border-2 border-dashed border-gray-200 group-hover:border-blue-400 rounded-2xl p-8 transition-all bg-gray-50 group-hover:bg-blue-50/30">
                            <div class="flex flex-col items-center text-center" id="upload-placeholder">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4 text-blue-900 transition-transform group-hover:scale-110">
                                    <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-600">Klik atau seret gambar ke sini</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG, atau JPEG (Maksimal 5MB)</p>
                            </div>
                            <div id="preview-container" class="hidden flex-col items-center">
                                <img id="output-image" class="max-h-64 rounded-xl shadow-md border-4 border-white object-contain">
                                <p class="mt-3 text-xs text-blue-600 font-bold bg-blue-100 px-3 py-1 rounded-full uppercase tracking-wider">Foto Terpilih</p>
                            </div>
                        </div>
                    </div>
                    @error('foto')
                        <p class="mt-2 text-xs text-red-500 font-medium"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-50 flex items-center gap-3">
                <button type="submit" class="flex-1 md:flex-none px-8 py-3 bg-blue-900 hover:bg-blue-800 text-white font-bold rounded-xl shadow-lg shadow-blue-900/20 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    Simpan ke Galeri
                </button>
                <button type="reset" onclick="resetPreview()" class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-all">
                    Reset
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('output-image');
            var placeholder = document.getElementById('upload-placeholder');
            var container = document.getElementById('preview-container');
            
            output.src = reader.result;
            placeholder.classList.add('hidden');
            container.classList.remove('hidden');
            container.classList.add('flex');
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function resetPreview() {
        document.getElementById('upload-placeholder').classList.remove('hidden');
        document.getElementById('preview-container').classList.add('hidden');
        document.getElementById('preview-container').classList.remove('flex');
        document.getElementById('output-image').src = "";
    }
</script>
@endsection