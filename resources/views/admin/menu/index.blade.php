@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 bg-gradient-to-br from-blue-900 to-indigo-800 p-8 rounded-3xl shadow-lg shadow-blue-900/20">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-white/10 backdrop-blur-md rounded-2xl">
                <i class="fas fa-sitemap text-2xl text-white"></i>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Arsitektur Navigasi</h1>
                <p class="text-blue-100/80 text-sm">Kelola struktur menu dan publikasikan perubahan ke user.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.menu.create') }}" class="flex items-center px-5 py-2.5 bg-white text-blue-900 rounded-xl font-bold hover:bg-blue-50 transition-all active:scale-95 shadow-sm">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Menu
            </a>
            
            <form action="{{ route('admin.menu.deploy') }}" method="POST" onsubmit="return confirm('Terapkan perubahan ke website utama? Ini akan membersihkan cache menu.')">
                @csrf
                <button type="submit" class="flex items-center px-6 py-2.5 bg-orange-500 text-white rounded-xl font-bold shadow-lg shadow-orange-500/30 hover:bg-orange-600 hover:-translate-y-0.5 active:scale-95 transition-all">
                    <i class="fas fa-rocket mr-2"></i> DEPLOY
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 flex items-center p-4 bg-emerald-50 text-emerald-700 rounded-2xl border border-emerald-100 animate-fade-in-down">
            <i class="fas fa-check-circle mr-3"></i> 
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-3xl overflow-hidden border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-wider">Struktur Hirarki Menu</th>
                        <th class="px-6 py-5 text-xs font-bold text-slate-500 uppercase tracking-wider">URL</th>
                        <th class="px-6 py-5 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Urutan</th>
                        <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($menus as $menu)
                        {{-- LEVEL 1 --}}
                        <tr class="group hover:bg-blue-50/30 transition-colors bg-white">
                            <td class="px-8 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-900 mr-4 shadow-sm group-hover:bg-blue-900 group-hover:text-white transition-all">
                                        <i class="{{ $menu->icon ?? 'fas fa-folder' }} text-sm"></i>
                                    </div>
                                    <span class="font-bold text-slate-800 tracking-tight">{{ $menu->name }}</span>
                                    <span class="ml-2 px-2 py-0.5 bg-blue-50 text-[9px] text-blue-600 rounded-md uppercase font-bold">L1</span>
                                </div>
                            </td>
                            <td class="px-6 py-4"><code class="text-xs text-slate-500">{{ $menu->url }}</code></td>
                            <td class="px-6 py-4 text-center"><span class="text-xs font-bold">{{ $menu->order }}</span></td>
                            <td class="px-8 py-4 text-right">@include('admin.menu._actions', ['item' => $menu])</td>
                        </tr>

                        @foreach($menu->children as $child)
                            {{-- LEVEL 2 --}}
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-4 pl-20 relative">
                                    <div class="absolute left-12 top-0 bottom-0 w-px bg-slate-200"></div>
                                    <div class="absolute left-12 top-1/2 w-6 h-px bg-slate-200"></div>
                                    <div class="flex items-center">
                                        <i class="{{ $child->icon ?? 'fas fa-chevron-right' }} text-slate-400 mr-3 text-xs"></i>
                                        <span class="text-sm font-semibold text-slate-700">{{ $child->name }}</span>
                                        <span class="ml-2 text-[8px] text-slate-400">L2</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400 font-mono">{{ $child->url }}</td>
                                <td class="px-6 py-4 text-center text-xs">{{ $child->order }}</td>
                                <td class="px-8 py-4 text-right">@include('admin.menu._actions', ['item' => $child])</td>
                            </tr>

                            @foreach($child->children as $grandChild)
                                {{-- LEVEL 3 --}}
                                <tr class="group hover:bg-slate-50/80 transition-colors">
                                    <td class="px-8 py-3 pl-32 relative">
                                        <div class="absolute left-12 top-0 bottom-0 w-px bg-slate-200"></div>
                                        <div class="absolute left-24 top-0 bottom-0 w-px bg-slate-200"></div>
                                        <div class="absolute left-24 top-1/2 w-4 h-px bg-slate-200"></div>
                                        <div class="flex items-center">
                                            <span class="text-xs font-medium text-slate-600 italic">{{ $grandChild->name }}</span>
                                            <span class="ml-2 text-[8px] text-slate-300">L3</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-[10px] text-slate-300">{{ $grandChild->url }}</td>
                                    <td class="px-6 py-3 text-center text-[10px]">{{ $grandChild->order }}</td>
                                    <td class="px-8 py-3 text-right">@include('admin.menu._actions', ['item' => $grandChild])</td>
                                </tr>

                                @foreach($grandChild->children as $greatGrandChild)
                                    {{-- LEVEL 4 --}}
                                    <tr class="group hover:bg-slate-100/50 transition-colors bg-slate-50/30">
                                        <td class="px-8 py-2 pl-44 relative">
                                            <div class="absolute left-12 top-0 bottom-0 w-px bg-slate-200"></div>
                                            <div class="absolute left-24 top-0 bottom-0 w-px bg-slate-200"></div>
                                            <div class="absolute left-36 top-0 bottom-0 w-px bg-slate-100"></div>
                                            <div class="absolute left-36 top-1/2 w-4 h-px bg-slate-100"></div>
                                            <span class="text-[11px] text-slate-400">{{ $greatGrandChild->name }}</span>
                                        </td>
                                        <td class="px-6 py-2 text-[10px] text-slate-300">{{ $greatGrandChild->url }}</td>
                                        <td class="px-6 py-2 text-center text-[10px]">{{ $greatGrandChild->order }}</td>
                                        <td class="px-8 py-2 text-right">@include('admin.menu._actions', ['item' => $greatGrandChild])</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection