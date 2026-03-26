@extends('layouts.admin')
@section('title', 'Edit Berita')

{{-- Tambahkan Asset Trix di sini jika belum ada di layout utama --}}
@push('styles')
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<style>
    /* Agar Trix Editor bisa di-resize secara vertikal */
    trix-editor {
        min-height: 400px !important;
        resize: vertical;
        overflow: auto;
        background-color: #f8fafc;
        /* bg-slate-50 */
    }

    /* Menghilangkan tombol upload file di Trix jika tidak diperlukan */
    .trix-button-group--file-tools {
        display: none !important;
    }

    /* 1. Paksa Trix Editor agar bisa di-resize */
    trix-editor {
        min-height: 400px !important;
        height: auto !important;
        resize: vertical !important;
        /* Memunculkan grip penarik di pojok kanan bawah */
        overflow: auto !important;
        background-color: #ffffff !important;
    }


    /* 3. Menghilangkan pembatasan tinggi dari pembungkus */
    .trix-container {
        display: block;
        width: 100%;
    }

    /* Mempercantik tampilan toolbar agar senada dengan UI Admin NTT */
    .trix-button-row {
        background-color: #f1f5f9 !important;
        /* slate-100 */
        border-bottom: 1px solid #e2e8f0 !important;
        /* slate-200 */
        padding: 4px !important;
    }

    .trix-button {
        border: none !important;
        background: transparent !important;
    }

    .trix-button--active {
        background-color: #e2e8f0 !important;
        /* slate-200 */
        border-radius: 6px;
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Tombol Kembali --}}
    <a href="{{ route('admin.berita.index') }}"
        class="inline-flex items-center text-slate-500 hover:text-blue-600 mb-6 transition-colors font-semibold text-sm">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Berita
    </a>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-xl font-bold text-slate-800">Formulir Perubahan Data</h3>
            <p class="text-slate-500 text-xs mt-1">Pastikan informasi berita sudah akurat sebelum melakukan
                pemutakhiran.</p>
        </div>

        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data"
            class="p-8 space-y-8">
            @csrf
            @method('PUT')

            {{-- Input Judul --}}
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Judul Berita</label>
                <input type="text" name="judul"
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none font-medium text-slate-800"
                    value="{{ old('judul', $berita->judul) }}" required>
                @error('judul') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori --}}
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Unit Kerja /
                    Wilayah</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-building text-slate-400"></i>
                    </div>

                    <select name="kategori"
                        class="w-full pl-11 pr-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:border-blue-500 transition-all outline-none font-medium text-slate-800 appearance-none cursor-pointer"
                        required>
                        <option value="" disabled selected>-- Pilih Unit Pengelola --</option>

                        @foreach(\App\Models\Berita::getEnumKategori() as $group => $items)
                        <optgroup label="{{ $group }}" class="font-bold text-blue-900 bg-slate-100">
                            @foreach($items as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $berita->kategori ?? '') == $kat ? 'selected'
                                : '' }}>
                                {{ $kat }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fas fa-chevron-down text-xs text-slate-400"></i>
                    </div>
                </div>
            </div>

            {{-- Input Konten dengan Trix Editor --}}
            <div class="space-y-2">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Isi Konten</label>
                {{-- Tambahkan border-slate-200 dan bg-slate-50 agar konsisten --}}
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50">
                    <input id="konten" type="hidden" name="konten" value="{{ old('konten', $berita->konten) }}">
                    <trix-editor input="konten"
                        class="trix-content p-4 outline-none prose prose-slate max-w-none bg-white"></trix-editor>
                </div>
                <p class="text-[10px] text-slate-400 italic mt-2">* Gunakan toolbar di atas untuk mengatur format teks
                    (Bold, Italic, List).</p>
                @error('konten') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
            </div>

            {{-- Visual Utama (Gambar) --}}
            <div class="space-y-4">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-wider">Visual Utama
                    (Gambar)</label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    {{-- Gambar Lama --}}
                    @if($berita->gambar)
                    <div class="relative group" id="currentImageWrapper">
                        <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Gambar Saat Ini:</p>
                        <div class="relative h-48 w-full rounded-2xl overflow-hidden border-2 border-slate-100">
                            <img src="{{ asset('storage/berita/' . $berita->gambar) }}"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    @endif

                    {{-- Upload Gambar Baru --}}
                    <div class="space-y-3">
                        <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Ganti Gambar:</p>
                        <label
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-slate-300 rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 hover:border-blue-400 transition-all"
                            id="dropzone">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-slate-500">
                                <i class="fas fa-cloud-upload-alt text-3xl mb-3"></i>
                                <p class="text-xs font-bold">Pilih file baru</p>
                                <p class="text-[10px] mt-1 italic tracking-widest text-slate-400">MAX. 2MB</p>
                            </div>
                            <input type="file" name="gambar" id="imgInput" class="hidden" accept="image/*">
                        </label>

                        <div id="newPreviewContainer" class="hidden relative">
                            <p class="text-[10px] font-bold text-blue-600 mb-2 uppercase italic">Preview Gambar Baru:
                            </p>
                            <img id="newPreview"
                                class="h-48 w-full object-cover rounded-2xl border-2 border-blue-500 shadow-lg shadow-blue-500/10">
                            <button type="button" id="cancelNewImg"
                                class="absolute top-9 right-3 bg-red-500 text-white w-7 h-7 rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                    </div>


                    <div class="space-y-2">
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-widest">Keterangan
                            Foto</label>
                        <input type="text" name="keterangan_gambar"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm"
                            placeholder="Contoh: Bapak Gubernur bersama Kepala BPAD NTT saat meninjau aset..." required>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.berita.index') }}"
                    class="px-8 py-4 text-xs font-black text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-[0.2em]">
                    Batal
                </a>
                <button type="submit"
                    class="px-10 py-4 bg-slate-900 hover:bg-blue-600 text-white text-xs font-black rounded-2xl shadow-xl shadow-slate-900/20 transition-all active:scale-95 uppercase tracking-[0.2em]">
                    Update Berita
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const imgInput = document.getElementById('imgInput');
    const newPreview = document.getElementById('newPreview');
    const newPreviewContainer = document.getElementById('newPreviewContainer');
    const dropzone = document.getElementById('dropzone');
    const cancelNewImg = document.getElementById('cancelNewImg');

    imgInput.onchange = evt => {
        const [file] = imgInput.files;
        if (file) {
            newPreview.src = URL.createObjectURL(file);
            newPreviewContainer.classList.remove('hidden');
            dropzone.classList.add('hidden');
        }
    }

    cancelNewImg.onclick = () => {
        imgInput.value = "";
        newPreviewContainer.classList.add('hidden');
        dropzone.classList.remove('hidden');
    }
</script>
@endsection