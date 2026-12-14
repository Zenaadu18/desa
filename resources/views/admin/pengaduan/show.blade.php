@extends('layouts.admin')
@section('title', 'Detail Laporan Warga')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-blue-600 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Laporan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between border-b pb-6 mb-6">
                <div>
                    <h3 class="text-xl font-black text-slate-800">{{ $pengaduan->judul }}</h3>
                    <p class="text-sm font-medium text-slate-400 mt-1 uppercase">{{ $pengaduan->kategori }}</p>
                </div>
                <div>
                    <span class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-widest
                        {{ $pengaduan->status == 'pending' ? 'bg-orange-100 text-orange-600' : '' }}
                        {{ $pengaduan->status == 'diproses' ? 'bg-blue-100 text-blue-600' : '' }}
                        {{ $pengaduan->status == 'selesai' ? 'bg-emerald-100 text-emerald-600' : '' }}
                    ">
                        {{ $pengaduan->status }}
                    </span>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <h4 class="text-xs font-black uppercase text-slate-400 mb-2">Tanggal Kejadian</h4>
                    <p class="text-sm font-bold text-slate-800">{{ \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase text-slate-400 mb-2">Isi Laporan</h4>
                    <div class="p-6 bg-slate-50 rounded-2xl text-sm font-medium text-slate-600 leading-relaxed border border-slate-100">
                        {{ $pengaduan->isi_laporan }}
                    </div>
                </div>
                
                @if($pengaduan->foto_bukti)
                <div>
                    <h4 class="text-xs font-black uppercase text-slate-400 mb-2">Lampiran Foto Bukti</h4>
                    <div class="rounded-2xl overflow-hidden border border-slate-200 inline-block bg-slate-50 p-2">
                        <img src="{{ asset('storage/' . $pengaduan->foto_bukti) }}" alt="Foto Bukti" class="max-w-full rounded-xl shadow-sm">
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
            <h4 class="text-xs font-black uppercase text-slate-400 mb-6 border-b pb-4">Informasi Pelapor</h4>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400">Nama Lengkap</p>
                    <p class="text-sm font-bold text-slate-800">{{ $pengaduan->nama_pelapor }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400">No. HP / WhatsApp</p>
                    @if($pengaduan->no_hp)
                        <p class="text-sm font-bold text-slate-800">{{ $pengaduan->no_hp }}</p>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $pengaduan->no_hp) }}" target="_blank" class="mt-2 inline-flex items-center text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg hover:bg-emerald-500 hover:text-white transition-colors">
                            <i class="fab fa-whatsapp mr-1"></i> Hubungi via WA
                        </a>
                    @else
                        <p class="text-sm font-medium text-slate-400 italic">Tidak dilampirkan</p>
                    @endif
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold text-slate-400">Tanggal Lapor</p>
                    <p class="text-sm font-bold text-slate-800">{{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
