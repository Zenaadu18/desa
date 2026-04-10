@extends('layouts.admin')
@section('title', 'Tambah Perangkat Desa')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 font-['Plus_Jakarta_Sans',sans-serif]">
    <div class="max-w-3xl mx-auto">
        {{-- Breadcrumb & Header --}}
        <div class="mb-10">
            <a href="{{ route('admin.pemerintah.index') }}"
                class="text-blue-600 font-black text-[10px] uppercase tracking-[0.2em] flex items-center gap-2 mb-4 hover:gap-3 transition-all">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
            <h1 class="text-3xl font-[900] text-slate-900 uppercase italic tracking-tighter">Tambah <span
                    class="text-blue-600">Personel</span></h1>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white p-8 md:p-12">
            <form action="{{ route('admin.pemerintah.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Nama Lengkap --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama
                            Lengkap</label>
                        <input type="text" name="name" required
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600 transition-all"
                            placeholder="Contoh: Budi Santoso, S.Kom">
                    </div>

                    {{-- Jabatan --}}
                    <div class="space-y-2">
                        <label
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jabatan</label>
                        <input type="text" name="position" required
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600 transition-all"
                            placeholder="Contoh: Sekretaris Desa">
                    </div>

                    {{-- Kategori --}}
                    <div class="space-y-2">
                        <label
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Kategori</label>
                        <select name="category" required
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600 transition-all">
                            <option value="Perangkat Desa">Perangkat Desa</option>
                            <option value="BPD">BPD</option>
                        </select>
                    </div>

                    {{-- Urutan --}}
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor Urut
                            Tampil</label>
                        <input type="number" name="order" required
                            class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600 transition-all"
                            placeholder="1">
                    </div>
                </div>

                {{-- Foto Profil --}}
                <div class="space-y-4">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Foto
                        Profil</label>
                    <div
                        class="flex items-center gap-6 p-6 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200">
                        <div id="preview-box" class="w-20 h-20 bg-slate-200 rounded-2xl overflow-hidden hidden">
                            <img id="image-preview" class="w-full h-full object-cover">
                        </div>
                        <input type="file" name="photo" id="photo-input"
                            class="text-xs font-bold text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-blue-600 file:text-white hover:file:bg-slate-900 transition-all">
                    </div>
                </div>

                {{-- Input Tugas & Fungsi --}}
                <div class="mb-6">
                    <label class="block text-slate-700 text-sm font-black uppercase tracking-widest mb-3">
                        Tugas & Fungsi
                    </label>
                    <textarea name="task_function"
                        class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-blue-500 focus:bg-white transition-all outline-none text-slate-600 font-medium"
                        rows="3"
                        placeholder="Contoh: Mengelola administrasi keuangan desa...">{{ old('task_function') }}</textarea>
                    @error('task_function')
                    <p class="text-rose-500 text-xs font-bold mt-2 italic">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Profil Singkat --}}
                <div class="mb-6">
                    <label class="block text-slate-700 text-sm font-black uppercase tracking-widest mb-3">
                        Profil Singkat / Biografi
                    </label>
                    <textarea name="profile"
                        class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-blue-500 focus:bg-white transition-all outline-none text-slate-600 font-medium"
                        rows="5"
                        placeholder="Ceritakan singkat mengenai latar belakang pejabat...">{{ old('profile') }}</textarea>
                    @error('profile')
                    <p class="text-rose-500 text-xs font-bold mt-2 italic">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktif --}}
                <div class="flex items-center gap-3 p-4 bg-blue-50 rounded-2xl">
                    <input type="checkbox" name="is_active" checked
                        class="w-5 h-5 text-blue-600 rounded-lg border-none focus:ring-0">
                    <label class="text-[10px] font-black text-blue-900 uppercase tracking-widest">Aktifkan di Website
                        Utama</label>
                </div>

                <button type="submit"
                    class="w-full bg-slate-900 hover:bg-blue-600 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] transition-all shadow-xl shadow-slate-200">
                    Simpan Data Personel
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('photo-input').onchange = evt => {
        const [file] = document.getElementById('photo-input').files
        if (file) {
            document.getElementById('preview-box').classList.remove('hidden')
            document.getElementById('image-preview').src = URL.createObjectURL(file)
        }
    }
</script>
@endsection