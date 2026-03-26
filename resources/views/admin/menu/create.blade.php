@extends('layouts.admin')

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8 bg-slate-50">
    <div class="max-w-4xl mx-auto">
        {{-- Header & Breadcrumb --}}
        <div class="mb-8">
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-xs text-slate-400">
                    <li><a href="{{ route('admin.menu.index') }}" class="hover:text-blue-900 transition-colors">Manajemen Menu</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-blue-900 font-semibold">Tambah Menu Baru</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Konfigurasi Navigasi</h1>
            <p class="text-slate-500 mt-1">Tambahkan elemen menu baru untuk navigasi utama atau sub-menu website.</p>
        </div>

        {{-- Error Validation --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl animate-pulse">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-red-500 mt-1 mr-3"></i>
                    <div>
                        <h3 class="text-sm font-bold text-red-800">Periksa kembali inputan Anda:</h3>
                        <ul class="mt-1 text-xs text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
            {{-- Form Header --}}
            <div class="bg-gradient-to-r from-blue-900 to-indigo-900 px-8 py-4">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/10 rounded-lg backdrop-blur-md text-white">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <span class="text-white font-medium">Formulir Menu Baru</span>
                </div>
            </div>

            <form action="{{ route('admin.menu.store') }}" method="POST" class="p-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    
                    {{-- Nama Menu --}}
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2 group-focus-within:text-blue-900 transition-colors">
                            Nama Menu <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-tag text-xs"></i>
                            </div>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-900 focus:bg-white transition-all outline-none text-slate-600 font-medium" 
                                placeholder="E.g. Prosedur Layanan" required>
                        </div>
                    </div>

                    {{-- Icon --}}
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2 group-focus-within:text-blue-900">
                            Icon (FontAwesome v6)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-icons text-xs"></i>
                            </div>
                            <input type="text" name="icon" value="{{ old('icon') }}"
                                class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-900 focus:bg-white transition-all outline-none text-slate-600 font-mono" 
                                placeholder="fas fa-file-invoice">
                        </div>
                    </div>

                    {{-- URL --}}
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2 group-focus-within:text-blue-900">
                            Tujuan URL / Route <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-link text-xs"></i>
                            </div>
                            <input type="text" name="url" value="{{ old('url') }}"
                                class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-900 focus:bg-white transition-all outline-none text-slate-600 font-mono" 
                                placeholder="pajak.pkb atau /info-pajak" required>
                        </div>
                    </div>

                    {{-- Parent Selector (Support Level 4) --}}
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2 group-focus-within:text-blue-900">
                            Parent (Induk Menu)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-folder-tree text-xs"></i>
                            </div>
                            <select name="parent_id" 
                                class="block w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-900 focus:bg-white appearance-none transition-all outline-none text-slate-600 font-medium">
                                <option value="">-- Set sebagai Menu Utama (Level 1) --</option>
                                @foreach($allMenus as $parent)
                                    <option value="{{ $parent->id }}">
                                        @if($parent->parent_id) — @endif {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-[10px]"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Urutan --}}
                    <div class="group">
                        <label class="block text-sm font-bold text-slate-700 mb-2 group-focus-within:text-blue-900">
                            Urutan Tampil
                        </label>
                        <input type="number" name="order" value="{{ old('order', 1) }}" min="1"
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-900 focus:bg-white transition-all outline-none text-slate-600 font-medium">
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-12 flex items-center justify-between border-t border-slate-100 pt-8">
                    <a href="{{ route('admin.menu.index') }}" class="group flex items-center text-slate-500 hover:text-slate-800 transition-colors">
                        <i class="fas fa-arrow-left mr-2 text-xs group-hover:-translate-x-1 transition-transform"></i>
                        <span class="text-sm font-bold">Kembali ke Daftar</span>
                    </a>
                    
                    <div class="flex space-x-4">
                        <button type="reset" class="px-6 py-3 text-sm font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition-all">
                            Reset Form
                        </button>
                        <button type="submit" class="relative px-8 py-3 bg-blue-900 text-white rounded-xl font-bold shadow-lg shadow-blue-900/20 hover:bg-blue-800 hover:-translate-y-0.5 active:scale-95 transition-all overflow-hidden group">
                            <span class="relative z-10">Simpan Menu</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        {{-- Tip Box --}}
        <div class="mt-6 bg-amber-50 rounded-2xl p-4 border border-amber-100 flex items-start space-x-4">
            <div class="bg-amber-100 p-2 rounded-lg text-amber-600">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div>
                <p class="text-xs text-amber-800 font-medium leading-relaxed">
                    <strong>Tip:</strong> Menu akan otomatis masuk ke status <strong>Draft</strong>. 
                    Gunakan tombol <strong>Deploy</strong> di halaman utama untuk memperbarui navigasi di website publik BAPENDA NTT.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection