@extends('layouts.admin')

@section('title', 'Hero Beranda')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Pengaturan Gambar Hero Beranda</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Unggah 1 atau lebih gambar latar hero beranda. Jika lebih dari 1 gambar aktif, tampilan akan berganti otomatis setiap 5 detik.
            </p>
        </div>
        <a href="{{ route('beranda') }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 self-start sm:self-auto">
            <i class="fas fa-external-link-alt text-[11px]" aria-hidden="true"></i>
            <span>Lihat Beranda</span>
        </a>
    </div>

    {{-- Form Tambah Gambar Hero --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fas fa-cloud-upload-alt text-blue-700" aria-hidden="true"></i>
            <span>Tambah Gambar Hero Baru</span>
        </h3>

        <form action="{{ route('admin.hero-banners.store') }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf

            <div class="md:col-span-5">
                <label for="hero_image" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    File Gambar <span class="text-rose-600">*</span>
                </label>
                <input id="hero_image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required
                    class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-200 rounded-xl p-1.5">
                <p class="text-[11px] text-slate-400 mt-1">Format JPG, PNG, atau WEBP (maks. 4 MB, disarankan rasio 16:9).</p>
            </div>

            <div class="md:col-span-4">
                <label for="hero_title" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Keterangan / Alt Text (Opsional)
                </label>
                <input id="hero_title" type="text" name="title" value="{{ old('title') }}" maxlength="150"
                    placeholder="Contoh: Panorama Perbukitan Camplong II"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
            </div>

            <div class="md:col-span-1">
                <label for="hero_order" class="block text-xs font-semibold text-slate-700 mb-1.5">Urutan</label>
                <input id="hero_order" type="number" name="order" value="{{ old('order', $banners->count() + 1) }}" min="0" max="999"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600">
            </div>

            <div class="md:col-span-2 flex items-center justify-between md:justify-end gap-3">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    <span>Aktif</span>
                </label>

                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-civic-navy text-white text-xs font-semibold hover:bg-blue-800 transition-colors">
                    <i class="fas fa-plus" aria-hidden="true"></i>
                    <span>Unggah</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Gambar Hero --}}
    @if($banners->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 mb-3">
                <i class="fas fa-panorama text-xl" aria-hidden="true"></i>
            </div>
            <h4 class="text-sm font-bold text-slate-800">Belum Ada Gambar Hero Kustom</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Saat ini beranda masih menampilkan gambar bawaan (<code class="text-slate-700">img/cover/gunung.webp</code>). Unggah satu atau beberapa gambar di atas untuk menggantinya.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($banners as $banner)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                    <div class="relative aspect-video bg-slate-900 overflow-hidden">
                        <img src="{{ asset('storage/' . $banner->image) }}"
                            alt="{{ $banner->title ?: 'Hero Banner' }}"
                            class="w-full h-full object-cover {{ $banner->is_active ? '' : 'opacity-45 grayscale' }}">
                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-900/80 text-white">
                                Urutan #{{ $banner->order }}
                            </span>
                            @if($banner->is_active)
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-600 text-white">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-600 text-white">Nonaktif</span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('admin.hero-banners.update', $banner) }}" method="POST" enctype="multipart/form-data"
                        class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                        @csrf
                        @method('PUT')

                        <div class="space-y-2.5">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Keterangan</label>
                                <input type="text" name="title" value="{{ $banner->title }}" maxlength="150"
                                    placeholder="Keterangan gambar..."
                                    class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-blue-600">
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Urutan</label>
                                    <input type="number" name="order" value="{{ $banner->order }}" min="0" max="999"
                                        class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:border-blue-600">
                                </div>
                                <div class="flex items-end pb-1">
                                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                                        <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}
                                            class="rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                                        <span>Tampilkan</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ganti Gambar (Opsional)</label>
                                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-slate-100 file:text-slate-700">
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-blue-700 text-white text-xs font-semibold hover:bg-blue-800 transition-colors">
                                Simpan
                            </button>

                            <div class="flex items-center gap-2">
                                <button type="submit" form="toggle-hero-{{ $banner->id }}"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                                <button type="submit" form="delete-hero-{{ $banner->id }}"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </form>

                    <form id="toggle-hero-{{ $banner->id }}" action="{{ route('admin.hero-banners.toggle', $banner) }}" method="POST" class="hidden">
                        @csrf
                        @method('PATCH')
                    </form>
                    <form id="delete-hero-{{ $banner->id }}" action="{{ route('admin.hero-banners.destroy', $banner) }}" method="POST"
                        onsubmit="return confirm('Hapus gambar hero ini?')" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
