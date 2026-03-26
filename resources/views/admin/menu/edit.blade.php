@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="mb-8 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Edit Menu: {{ $menu->name }}</h1>
        <a href="{{ route('admin.menu.index') }}" class="text-sm text-slate-500 hover:text-blue-600">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
        <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Menu --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Nama Menu</label>
                    <input type="text" name="name" value="{{ $menu->name }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>

                {{-- Icon (FontAwesome) --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Icon Class (e.g., fas fa-home)</label>
                    <input type="text" name="icon" value="{{ $menu->icon }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>

                {{-- URL --}}
                <div class="space-y-2 md:col-span-2">
                    <label class="text-sm font-bold text-slate-700">URL / Route</label>
                    <input type="text" name="url" value="{{ $menu->url }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-mono text-sm bg-slate-50">
                </div>

                {{-- Parent Menu (Untuk mengatur Hirarki) --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Parent (Induk Menu)</label>
                    <select name="parent_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none appearance-none bg-white">
                        <option value="">-- Sebagai Root (Level 1) --</option>
                        @foreach($allMenus as $m)
                            <option value="{{ $m->id }}" {{ $menu->parent_id == $m->id ? 'selected' : '' }}>
                                {{ $m->name }} ({{ $m->url }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-400 italic">*Pilih parent jika ingin menjadikan ini Sub-Menu</p>
                </div>

                {{-- Urutan --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Urutan (Order)</label>
                    <input type="number" name="order" value="{{ $menu->order }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
            </div>

            <div class="mt-10 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-blue-900 text-white rounded-xl font-bold hover:bg-blue-800 transition-all shadow-lg shadow-blue-900/20">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection