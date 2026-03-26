@extends('layouts.admin')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tighter italic">Manajemen <span class="text-blue-600">Peraturan</span></h1>
                <p class="text-slate-500 font-bold">Kelola basis regulasi pajak dan aset daerah</p>
            </div>
            <a href="{{ route('admin.peraturan.create') }}" class="bg-slate-900 hover:bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Peraturan
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded-r-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-white overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-900 text-blue-200">
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest">Regulasi</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-center">Tahun</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($peraturan as $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-blue-600 font-black text-[10px] uppercase block mb-1">{{ $p->nomor }}</span>
                            <span class="text-slate-800 font-bold block">{{ $p->judul }}</span>
                            <span class="text-slate-400 text-[10px] font-bold uppercase">{{ $p->jenis }}</span>
                        </td>
                        <td class="px-8 py-6 text-center font-black text-slate-900 italic">{{ $p->tahun }}</td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('admin.peraturan.edit', $p->id) }}" class="w-10 h-10 flex items-center justify-center bg-amber-100 text-amber-600 rounded-xl hover:bg-amber-600 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.peraturan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection