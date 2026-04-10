@extends('layouts.admin')
@section('title', 'Kelola Perangkat Desa')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 px-4 font-['Plus_Jakarta_Sans',sans-serif]">
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-[900] text-slate-900 uppercase tracking-tighter italic">
                    Struktur <span class="text-blue-600">Organisasi</span>
                </h1>
                <p class="text-slate-500 font-bold text-xs uppercase tracking-widest mt-1">Kelola data pejabat dan perangkat desa</p>
            </div>
            <a href="{{ route('admin.pemerintah.create') }}" class="bg-blue-600 hover:bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-200 flex items-center gap-3 group">
                <i class="fas fa-user-plus group-hover:scale-110 transition-transform"></i> Tambah Perangkat
            </a>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="mb-8 p-5 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 shadow-sm rounded-r-2xl flex items-center gap-4">
                <div class="w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center text-xs shadow-lg shadow-emerald-200">
                    <i class="fas fa-check"></i>
                </div>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Data Table Card --}}
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white">
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] w-20">Urutan</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em]">Profil & Jabatan</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em]">Kategori</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-center">Status</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($officials as $o)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            {{-- Order Number --}}
                            <td class="px-8 py-6">
                                <span class="w-10 h-10 flex items-center justify-center bg-slate-100 text-slate-500 rounded-xl font-black italic text-sm group-hover:bg-blue-600 group-hover:text-white transition-all">
                                    #{{ $o->order }}
                                </span>
                            </td>

                            {{-- Name & Position --}}
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    {{-- Image Accessor dari Model --}}
                                    <div class="relative">
                                        <img src="{{ $o->photo }}" alt="{{ $o->name }}" class="w-14 h-14 rounded-2xl object-cover shadow-md border-2 border-white">
                                        @if($o->is_active)
                                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full"></div>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-slate-900 font-[900] block text-lg leading-tight">{{ $o->name }}</span>
                                        <span class="text-blue-600 font-bold text-[10px] uppercase tracking-wider block mt-1">
                                            <i class="fas fa-briefcase mr-1 opacity-50"></i> {{ $o->position }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="px-8 py-6">
                                <span class="px-4 py-1.5 bg-slate-100 text-slate-600 rounded-lg font-black text-[9px] uppercase tracking-widest border border-slate-200">
                                    {{ $o->category }}
                                </span>
                            </td>

                            {{-- Status Active --}}
                            <td class="px-8 py-6 text-center">
                                @if($o->is_active)
                                    <span class="text-emerald-500 text-xs font-black italic uppercase tracking-tighter">Aktif</span>
                                @else
                                    <span class="text-slate-300 text-xs font-black italic uppercase tracking-tighter">Nonaktif</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-8 py-6">
                                <div class="flex justify-center gap-3">
                                    {{-- Edit Button --}}
                                    <a href="{{ route('admin.pemerintah.edit', $o->id) }}" class="w-11 h-11 flex items-center justify-center bg-amber-50 text-amber-600 rounded-2xl hover:bg-amber-500 hover:text-white transition-all shadow-sm border border-amber-100 group/btn">
                                        <i class="fas fa-pen-nib text-xs group-hover/btn:rotate-12 transition-transform"></i>
                                    </a>
                                    
                                    {{-- Delete Button --}}
                                    <form action="{{ route('admin.pemerintah.destroy', $o->id) }}" method="POST" onsubmit="return confirm('Hapus data {{ $o->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="w-11 h-11 flex items-center justify-center bg-rose-50 text-rose-600 rounded-2xl hover:bg-rose-600 hover:text-white transition-all shadow-sm border border-rose-100 group/btn">
                                            <i class="fas fa-trash-alt text-xs group-hover/btn:shake transition-transform"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Empty State --}}
            @if($officials->isEmpty())
                <div class="py-20 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-slate-50 text-slate-300 rounded-full mb-4">
                        <i class="fas fa-users-slash text-3xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold text-sm italic">Belum ada data perangkat desa yang diinput.</p>
                </div>
            @endif
        </div>

        {{-- Footer Info --}}
        <div class="mt-8 text-center">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em]">Sistem Informasi Personel BPAD NTT • 2026</p>
        </div>
    </div>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-10deg); }
        75% { transform: rotate(10deg); }
    }
    .group-hover\/btn\:shake:hover {
        animation: shake 0.3s ease-in-out infinite;
    }
</style>
@endsection