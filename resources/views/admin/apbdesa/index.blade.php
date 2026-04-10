@extends('layouts.admin') {{-- Sesuaikan dengan master layout admin Anda --}}\
@section('title', 'Kelola APBDesa')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen APBDesa</h1>
            <p class="text-sm text-slate-500 font-medium">Kelola data pendapatan dan belanja desa tahun {{ $tahun }}</p>
        </div>
        {{-- Tombol Tambah Anggaran --}}
        <a href="{{ route('admin.apbdesa.create') }}"
            class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 active:scale-95">
            <i class="fas fa-plus-circle mr-2 text-sm"></i> Tambah Anggaran
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div
            class="bg-emerald-50 border border-emerald-100 p-6 rounded-[2rem] flex items-center shadow-sm relative overflow-hidden">
            <div
                class="w-14 h-14 bg-emerald-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-200 z-10">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <div class="ml-5 z-10">
                <p class="text-[10px] font-black uppercase tracking-widest text-emerald-600/70">Anggaran Pendapatan</p>
                <h3 class="text-xl font-bold text-slate-800">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</h3>
                {{-- Tambahkan baris realisasi agar terlihat bedanya --}}
                <p class="text-[10px] text-slate-500 mt-1">
                    Realisasi: <span class="font-bold text-emerald-700">Rp {{ number_format($realisasi_pendapatan, 0,
                        ',', '.') }}</span>
                </p>
            </div>
            {{-- Dekorasi Background --}}
            <i class="fas fa-arrow-down absolute -right-4 -bottom-4 text-8xl text-emerald-100/50"></i>
        </div>

        <div
            class="bg-rose-50 border border-rose-100 p-6 rounded-[2rem] flex items-center shadow-sm relative overflow-hidden">
            <div
                class="w-14 h-14 bg-rose-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-rose-200 z-10">
                <i class="fas fa-shopping-bag text-xl"></i>
            </div>
            <div class="ml-5 z-10">
                <p class="text-[10px] font-black uppercase tracking-widest text-rose-600/70">Anggaran Belanja</p>
                <h3 class="text-xl font-bold text-slate-800">Rp {{ number_format($total_belanja, 0, ',', '.') }}</h3>
                {{-- Tambahkan baris realisasi agar terlihat bedanya --}}
                <p class="text-[10px] text-slate-500 mt-1">
                    Realisasi: <span class="font-bold text-rose-700">Rp {{ number_format($realisasi_belanja, 0, ',',
                        '.') }}</span>
                </p>
            </div>
            {{-- Dekorasi Background --}}
            <i class="fas fa-arrow-up absolute -right-4 -bottom-4 text-8xl text-rose-100/50"></i>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400">Rincian
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400">Kategori
                        </th> {{-- Tambah Kolom Ini --}}
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400">Jenis</th>
                        <th
                            class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">
                            Anggaran</th>
                        <th
                            class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">
                            Realisasi</th>
                        <th
                            class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($apbdesa as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-slate-700 block">{{ $item->rincian }}</span>
                            <span class="text-[10px] text-slate-400 italic">Tahun {{ $item->tahun }}</span>
                        </td>

                        {{-- Tampilan Kolom Kategori --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-1.5 h-1.5 rounded-full {{ $item->jenis == 'pendapatan' ? 'bg-emerald-400' : 'bg-rose-400' }}">
                                </div>
                                <span class="text-xs font-semibold text-slate-600 uppercase tracking-tight">
                                    {{ $item->kategori }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span
                                class="inline-flex px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter {{ $item->jenis == 'pendapatan' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-sm text-slate-700">
                            {{ number_format($item->anggaran, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-sm text-blue-600">
                            {{ number_format($item->realisasi, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.apbdesa.edit', $item->id) }}"
                                    class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all duration-200"
                                    title="Edit Data">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>

                                {{-- Form Hapus --}}
                                <form action="{{ route('admin.apbdesa.destroy', $item->id) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $item->rincian }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all duration-200"
                                        title="Hapus Data">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection