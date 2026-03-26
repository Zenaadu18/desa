@extends('layouts.admin')

@section('title', 'Kelola Isi Halaman')

@section('content')
<div class="min-h-screen py-10 px-4 bg-slate-50">
    <div class="max-w-6xl mx-auto">
        {{-- Header Section --}}
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Isi Halaman</h1>
                <p class="text-slate-500 mt-1 font-medium">Isi konten statis untuk menu yang memiliki target URL spesifik.</p>
            </div>
            <div>
                <a href="{{ route('admin.menu.index') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all shadow-sm">
                    <i class="fas fa-sitemap mr-2 text-blue-500"></i> Atur Struktur Menu
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-md">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-lg"></i>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- Table Container --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900 border-b border-slate-800">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Struktur Navigasi</th>
                        <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Path / URL</th>
                        <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Status Konten</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($menus as $menu)
                        {{-- LEVEL 1: PARENT --}}
                        <tr class="bg-slate-50/50 group font-bold">
                            <td class="px-8 py-5">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mr-3 shadow-sm">
                                        <i class="fas fa-folder-open text-xs"></i>
                                    </div>
                                    <span class="text-slate-900 uppercase tracking-tight text-sm">{{ $menu->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-xs font-mono {{ $menu->url == '#' ? 'text-slate-300 italic' : 'text-slate-400 bg-slate-200/50 px-2 py-1 rounded' }}">
                                    {{ $menu->url }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                @if($menu->url == '#')
                                    <span class="text-[10px] text-slate-300 italic font-bold tracking-widest uppercase">Dropdown Group</span>
                                @elseif($menu->page)
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[9px] font-black rounded-full uppercase tracking-tighter border border-emerald-200 shadow-sm"><i class="fas fa-check-circle mr-1"></i> Terbit</span>
                                @else
                                    <span class="px-3 py-1 bg-slate-100 text-slate-400 text-[9px] font-black rounded-full uppercase tracking-tighter border border-slate-200"><i class="far fa-circle mr-1 text-[8px]"></i> Belum Diisi</span>
                                @endif
                            </td>
                            <td class="px-8 py-5 text-right">
                                @if($menu->url != '#')
                                    <a href="{{ route('admin.pages.create', ['menu_id' => $menu->id]) }}" class="inline-flex items-center px-4 py-2 {{ $menu->page ? 'bg-white border border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-md shadow-blue-600/20' }} rounded-xl text-[10px] font-bold transition-all transform hover:-translate-y-0.5">
                                        <i class="fas {{ $menu->page ? 'fa-pen-nib' : 'fa-plus' }} mr-2 text-[9px]"></i>
                                        {{ $menu->page ? 'Edit Halaman' : 'Isi Konten' }}
                                    </a>
                                @else
                                    <span class="text-[9px] font-black text-slate-200 italic uppercase">No Content Required</span>
                                @endif
                            </td>
                        </tr>

                        {{-- LEVEL 2: CHILDREN --}}
                        @foreach($menu->children as $child)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-16 py-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-angle-right text-slate-300 mr-3"></i>
                                        <span class="font-semibold text-slate-700 text-sm group-hover:text-blue-600 transition-colors">{{ $child->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-mono {{ $child->url == '#' ? 'text-slate-300 italic' : 'text-slate-400' }}">
                                        {{ $child->url }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($child->url == '#')
                                        <span class="text-[10px] text-slate-300 italic font-bold tracking-widest uppercase">Dropdown Group</span>
                                    @elseif($child->page)
                                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[9px] font-black rounded-full uppercase tracking-tighter border border-emerald-200 shadow-sm"><i class="fas fa-check-circle mr-1"></i> Terbit</span>
                                    @else
                                        <span class="px-3 py-1 bg-slate-100 text-slate-400 text-[9px] font-black rounded-full uppercase tracking-tighter border border-slate-200"><i class="far fa-circle mr-1 text-[8px]"></i> Belum Diisi</span>
                                    @endif
                                </td>
                                <td class="px-8 py-4 text-right">
                                    @if($child->url != '#')
                                        <a href="{{ route('admin.pages.create', ['menu_id' => $child->id]) }}" class="inline-flex items-center px-4 py-2 {{ $child->page ? 'bg-white border border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-md shadow-blue-600/20' }} rounded-xl text-[10px] font-bold transition-all transform hover:-translate-y-0.5">
                                            <i class="fas {{ $child->page ? 'fa-pen-nib' : 'fa-plus' }} mr-2 text-[9px]"></i>
                                            {{ $child->page ? 'Edit Halaman' : 'Isi Konten' }}
                                        </a>
                                    @else
                                        <span class="text-[9px] font-black text-slate-200 italic uppercase">No Content Required</span>
                                    @endif
                                </td>
                            </tr>

                            {{-- LEVEL 3: GRANDCHILDREN --}}
                            @foreach($child->children as $grand)
                                <tr class="hover:bg-orange-50/20 transition-colors group">
                                    <td class="px-24 py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-caret-right text-orange-300 mr-2 text-xs"></i>
                                            <span class="text-slate-500 text-xs font-medium">{{ $grand->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 italic font-mono text-[10px] text-slate-300">
                                        {{ $grand->url }}
                                    </td>
                                    <td class="px-6 py-3">
                                        @if($grand->url == '#')
                                            <span class="text-[10px] text-slate-300 italic font-bold tracking-widest uppercase">Dropdown Group</span>
                                        @elseif($grand->page)
                                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[9px] font-black rounded-full uppercase tracking-tighter border border-emerald-200 shadow-sm"><i class="fas fa-check-circle mr-1"></i> Terbit</span>
                                        @else
                                            <span class="px-3 py-1 bg-slate-100 text-slate-400 text-[9px] font-black rounded-full uppercase tracking-tighter border border-slate-200"><i class="far fa-circle mr-1 text-[8px]"></i> Belum Diisi</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-3 text-right text-xs">
                                        @if($grand->url != '#')
                                            <a href="{{ route('admin.pages.create', ['menu_id' => $grand->id]) }}" class="inline-flex items-center px-4 py-2 {{ $grand->page ? 'bg-white border border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-md shadow-blue-600/20' }} rounded-xl text-[10px] font-bold transition-all transform hover:-translate-y-0.5">
                                                <i class="fas {{ $grand->page ? 'fa-pen-nib' : 'fa-plus' }} mr-2 text-[9px]"></i>
                                                {{ $grand->page ? 'Edit Halaman' : 'Isi Konten' }}
                                            </a>
                                        @else
                                            <span class="text-[9px] font-black text-slate-200 italic uppercase">No Content Required</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-th-list text-slate-200 text-5xl mb-4"></i>
                                    <p class="text-slate-400 font-medium italic text-sm">Belum ada menu yang dibuat di Manajemen Menu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection