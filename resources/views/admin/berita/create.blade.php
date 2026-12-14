@extends('layouts.admin')
@section('title', 'Tambah Berita Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <a href="{{ route('admin.berita.index') }}" class="civic-btn-secondary text-xs">
        <i class="fas fa-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Daftar Berita</span>
    </a>

    <div class="civic-card overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
            <h2 class="text-lg font-bold text-slate-900">Publikasi Berita Baru</h2>
            <p class="text-xs text-slate-600 mt-0.5">Buat artikel informasi resmi untuk warga Desa Camplong II.</p>
        </div>

        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="berita_judul" class="civic-label">Judul Berita <span class="text-rose-600">*</span></label>
                <input id="berita_judul" type="text" name="judul" value="{{ old('judul') }}"
                    class="civic-input"
                    placeholder="Contoh: Musyawarah Perencanaan Pembangunan Desa Camplong II" required>
                @error('judul') <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="berita_kategori" class="civic-label">Kategori Berita <span class="text-rose-600">*</span></label>
                <select id="berita_kategori" name="kategori" required class="civic-input">
                    <option value="" disabled @selected(!old('kategori'))>-- Pilih Kategori --</option>
                    @foreach(\App\Models\Berita::getEnumValues('kategori') as $kat)
                        <option value="{{ $kat }}" @selected(old('kategori') == $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
                @error('kategori') <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="konten" class="civic-label">Isi Konten <span class="text-rose-600">*</span></label>
                <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                    <input id="konten" type="hidden" name="konten" value="{{ old('konten') }}">
                    <trix-editor input="konten" class="trix-content p-4 outline-none min-h-[320px] prose prose-slate max-w-none bg-white"></trix-editor>
                </div>
                @error('konten') <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-4">
                <label for="imgInput" class="civic-label">Gambar Utama <span class="text-rose-600">*</span></label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label id="dropzone" for="imgInput"
                        class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer bg-slate-50 hover:bg-blue-50/40 hover:border-blue-500 transition-colors p-4 text-center">
                        <i class="fas fa-image text-blue-700 text-xl mb-2" aria-hidden="true"></i>
                        <p class="text-xs font-semibold text-slate-700">Pilih Gambar</p>
                        <p class="text-[11px] text-slate-500 mt-1">JPG, JPEG, PNG (Maks. 2MB)</p>
                        <input type="file" name="gambar" id="imgInput" class="hidden" accept="image/jpeg,image/png,image/jpg" required>
                    </label>

                    <div id="previewWrapper" class="hidden">
                        <div class="relative h-48 w-full rounded-xl overflow-hidden border border-slate-200">
                            <img id="newPreview" class="w-full h-full object-cover" alt="Pratinjau gambar berita">
                            <button type="button" id="removeImg" aria-label="Hapus gambar pratinjau"
                                class="absolute top-2.5 right-2.5 bg-rose-600 text-white w-8 h-8 rounded-lg flex items-center justify-center hover:bg-rose-700 transition-colors">
                                <i class="fas fa-times text-xs" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @error('gambar') <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror

                <div>
                    <label for="keterangan_gambar" class="civic-label">Keterangan Foto <span class="text-rose-600">*</span></label>
                    <input id="keterangan_gambar" type="text" name="keterangan_gambar" value="{{ old('keterangan_gambar') }}"
                        class="civic-input" placeholder="Contoh: Kepala Desa Camplong II membuka kegiatan musyawarah..." required>
                    @error('keterangan_gambar') <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-200">
                <a href="{{ route('admin.berita.index') }}" class="civic-btn-secondary">Batal</a>
                <button type="submit" class="civic-btn-primary">Simpan &amp; Terbitkan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const imgInput = document.getElementById('imgInput');
    const newPreview = document.getElementById('newPreview');
    const previewWrapper = document.getElementById('previewWrapper');
    const dropzone = document.getElementById('dropzone');
    const removeImg = document.getElementById('removeImg');

    imgInput?.addEventListener('change', () => {
        const [file] = imgInput.files;
        if (file) {
            newPreview.src = URL.createObjectURL(file);
            previewWrapper.classList.remove('hidden');
            dropzone.classList.add('hidden');
        }
    });

    removeImg?.addEventListener('click', () => {
        imgInput.value = '';
        previewWrapper.classList.add('hidden');
        dropzone.classList.remove('hidden');
    });
</script>
@endpush
@endsection
