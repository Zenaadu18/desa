@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-red-700 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        {{-- Dekorasi Warning Pattern --}}
        <div class="absolute top-0 right-0 w-80 h-80 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10">
            <span class="text-red-200 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Suara Warga Desa Camplong II</span>
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter text-white">Pusat Laporan & Aduan</h1>
            <p class="text-red-100 mt-4 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">Laporkan keluhan atau aspirasi Anda secara aman</p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-6xl mx-auto px-6 -mt-32 relative z-30">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            {{-- Form Laporan (Kiri) --}}
            <div class="lg:col-span-7">
                <div class="bg-white rounded-[3.5rem] p-10 md:p-14 shadow-2xl shadow-red-900/10 border border-white">
                    <div class="flex items-center gap-5 mb-10 border-b border-slate-100 pb-8">
                        <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center text-red-700 shadow-sm">
                            <i class="fas fa-bullhorn text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-slate-900 font-black uppercase text-sm italic">Formulir Pengaduan</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Laporan Anda akan segera kami tindaklanjuti</p>
                        </div>
                    </div>

                    <form action="#" method="POST" class="space-y-7" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Judul Laporan</label>
                            <input type="text" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-red-700 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-slate-900" placeholder="Contoh: Jalan Rusak di Dusun III">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Kategori Laporan</label>
                                <select class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-red-700 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-slate-900">
                                    <option>Pilih Kategori</option>
                                    <option>Infrastruktur & Jalan</option>
                                    <option>Pelayanan Administrasi</option>
                                    <option>Keamanan & Ketertiban</option>
                                    <option>Bantuan Sosial (Bansos)</option>
                                    <option>Lain-lain</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Tanggal Kejadian</label>
                                <input type="date" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-red-700 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-slate-900">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Isi Laporan / Keluhan</label>
                            <textarea rows="5" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-red-700 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-slate-900" placeholder="Jelaskan secara detail kejadian atau keluhan Anda..."></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Lampiran Foto (Bukti)</label>
                            <div class="relative group">
                                <input type="file" class="hidden" id="foto-bukti">
                                <label for="foto-bukti" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer bg-slate-50 hover:bg-red-50 hover:border-red-200 transition-all">
                                    <i class="fas fa-camera text-slate-400 mb-2"></i>
                                    <span class="text-[10px] font-black text-slate-400 uppercase">Klik untuk upload foto bukti</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-red-700 text-white font-[900] uppercase italic py-5 rounded-[2rem] hover:bg-slate-900 transition-all shadow-2xl shadow-red-900/20 tracking-[0.2em] text-sm">
                            Kirim Laporan Anda
                        </button>
                    </form>
                </div>
            </div>

            {{-- Sidebar Info (Kanan) --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Statistik Laporan --}}
                <div class="bg-white rounded-[3rem] p-10 shadow-xl shadow-red-900/5 border border-slate-50 text-center">
                    <h4 class="text-slate-400 font-black uppercase text-[10px] mb-8 tracking-widest italic">Total Aduan Masuk</h4>
                    <h2 class="text-6xl font-[900] text-red-700 italic mb-2 tracking-tighter">124</h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase italic">Laporan Terverifikasi</p>
                </div>

                {{-- Kebijakan Privasi --}}
                <div class="bg-slate-900 rounded-[3rem] p-10 text-white shadow-xl relative overflow-hidden">
                    <i class="fas fa-user-secret absolute -right-6 -bottom-6 text-white/5 text-8xl"></i>
                    <h4 class="text-xs font-black uppercase italic mb-6 tracking-widest border-l-4 border-red-600 pl-4">Kerahasiaan</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 font-medium italic">
                        Identitas pelapor **dijamin kerahasiaannya**. Kami hanya menggunakan data Anda untuk keperluan klarifikasi dan tindak lanjut laporan di tingkat Desa Camplong II.
                    </p>
                </div>

                {{-- Alur Tindak Lanjut --}}
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                    <h5 class="text-[10px] font-black uppercase text-slate-900 tracking-widest mb-6 border-b pb-4 italic">Alur Proses</h5>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <span class="w-6 h-6 bg-red-700 rounded-lg flex items-center justify-center text-white text-[10px] font-bold">1</span>
                            <p class="text-[10px] text-slate-500 font-bold uppercase italic">Validasi & Verifikasi oleh Admin</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="w-6 h-6 bg-red-700 rounded-lg flex items-center justify-center text-white text-[10px] font-bold">2</span>
                            <p class="text-[10px] text-slate-500 font-bold uppercase italic">Diteruskan ke Bagian Terkait</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="w-6 h-6 bg-red-700 rounded-lg flex items-center justify-center text-white text-[10px] font-bold">3</span>
                            <p class="text-[10px] text-slate-500 font-bold uppercase italic">Penyelesaian & Konfirmasi Pelapor</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection