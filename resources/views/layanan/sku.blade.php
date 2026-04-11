@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        {{-- Pattern Lingkaran Dekoratif --}}
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-orange-500/5 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>
        
        <div class="relative z-10">
            <span class="text-orange-400 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Legalitas UMKM Desa</span>
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter">Surat Keterangan Usaha</h1>
            <p class="text-blue-300 mt-4 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">Mendukung Ekonomi Kreatif Desa Camplong II</p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-6xl mx-auto px-6 -mt-32 relative z-20">
        
        {{-- Alert Notifikasi --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-500 text-white rounded-[2rem] font-bold text-sm shadow-xl shadow-green-500/20 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-6 bg-red-500 text-white rounded-[2rem] font-bold text-sm shadow-xl shadow-red-500/20">
                <p class="mb-2 uppercase italic tracking-wider">Terjadi Kesalahan:</p>
                <ul class="list-disc ml-5 font-medium opacity-90">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            {{-- Form Section (Kiri) --}}
            <div class="lg:col-span-7">
                <div class="bg-white rounded-[3.5rem] p-10 md:p-14 shadow-2xl shadow-blue-900/10 border border-white">
                    <div class="flex items-center gap-5 mb-10">
                        <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-store text-blue-900 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-blue-900 font-black uppercase text-sm italic">Detail Usaha</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Informasi legalitas bisnis Anda</p>
                        </div>
                    </div>

                    {{-- PENTING: Action ke pengajuan.store & Enctype untuk upload foto --}}
                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                        @csrf
                        {{-- Hidden ID Layanan --}}
                        <input type="hidden" name="layanan_id" value="{{ $layanan->id }}">

                        {{-- Data Personal --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nama Pemilik</label>
                                <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', Auth::user()->name) }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Sesuai KTP" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">NIK Pemilik</label>
                                <input type="number" name="nik_pemilik" value="{{ old('nik_pemilik', Auth::user()->nik) }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="16 Digit NIK" required>
                            </div>
                        </div>

                        {{-- Data Usaha --}}
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nama Usaha / Dagang</label>
                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Contoh: Kios Berkah Jaya" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Bidang / Jenis Usaha</label>
                                <select name="bidang_usaha" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                                    <option value="">Pilih Bidang</option>
                                    <option value="Perdagangan" {{ old('bidang_usaha') == 'Perdagangan' ? 'selected' : '' }}>Perdagangan / Sembako</option>
                                    <option value="Kuliner" {{ old('bidang_usaha') == 'Kuliner' ? 'selected' : '' }}>Kuliner / Makanan</option>
                                    <option value="Jasa" {{ old('bidang_usaha') == 'Jasa' ? 'selected' : '' }}>Jasa / Service</option>
                                    <option value="Pertanian" {{ old('bidang_usaha') == 'Pertanian' ? 'selected' : '' }}>Pertanian / Peternakan</option>
                                    <option value="Kerajinan" {{ old('bidang_usaha') == 'Kerajinan' ? 'selected' : '' }}>Kerajinan / Industri Rumah Tangga</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Lama Usaha (Tahun/Bulan)</label>
                                <input type="text" name="lama_usaha" value="{{ old('lama_usaha') }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Contoh: 2 Tahun" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Alamat Lokasi Usaha</label>
                            <textarea name="alamat_usaha" rows="3" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Alamat lengkap tempat usaha dijalankan..." required>{{ old('alamat_usaha') }}</textarea>
                        </div>

                        {{-- Upload Berkas --}}
                        <div class="pt-8 border-t border-slate-50">
                            <h4 class="text-blue-900 font-black uppercase text-[10px] mb-6 italic tracking-widest flex items-center gap-2">
                                <i class="fas fa-upload text-orange-500"></i> Unggah Dokumentasi (Max 2MB)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Foto KTP Pemilik</label>
                                    <input type="file" name="lampiran_file[ktp_pemilik]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Foto Lokasi Usaha</label>
                                    <input type="file" name="lampiran_file[foto_usaha]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
                                </div>
                            </div>
                        </div>

                        {{-- Bagian Tanda Tangan --}}
                        <div class="pt-8 border-t border-slate-100">
                            <h4 class="text-blue-900 font-black uppercase text-[10px] mb-4 italic tracking-widest flex items-center gap-2">
                                <i class="fas fa-pen-nib text-orange-500"></i> Spesimen Tanda Tangan Digital
                            </h4>
                            
                            <div class="relative bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 p-4">
                                <canvas id="signature-pad" class="w-full h-48 bg-white rounded-2xl cursor-crosshair"></canvas>
                                
                                <div class="absolute bottom-6 right-6 flex gap-2">
                                    <button type="button" id="clear-signature" class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-[9px] font-black uppercase tracking-wider hover:bg-red-200 transition-all">
                                        <i class="fas fa-eraser mr-1"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            <p class="text-[9px] text-slate-400 mt-3 ml-5 font-bold italic">*Gunakan mouse atau jari Anda untuk menandatangani di dalam kotak di atas.</p>
                            
                            {{-- Hidden input untuk menampung data gambar --}}
                            <input type="hidden" name="tanda_tangan" id="tanda_tangan">
                        </div>

                        <button type="submit" class="w-full bg-blue-900 text-white font-[900] uppercase italic py-5 rounded-[2rem] hover:bg-orange-500 transition-all shadow-2xl shadow-blue-900/20 tracking-[0.2em] text-sm flex items-center justify-center gap-3">
                            <i class="fas fa-paper-plane text-xs"></i>
                            Kirim Data Usaha
                        </button>
                    </form>
                </div>
            </div>

            {{-- Info Section (Kanan) --}}
            <div class="lg:col-span-5 space-y-8">
                {{-- Card Persyaratan --}}
                <div class="bg-white rounded-[3rem] p-10 shadow-xl shadow-blue-900/5 border border-slate-50">
                    <h4 class="text-blue-900 font-[900] uppercase text-[11px] mb-8 tracking-[0.2em] italic border-l-4 border-orange-500 pl-4">Syarat Berkas</h4>
                    
                    <ul class="space-y-5">
                        <li class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center group-hover:bg-blue-900 group-hover:text-white transition-all">
                                <i class="fas fa-id-card-alt text-sm"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-500 uppercase italic">KTP & KK Pemilik Usaha</span>
                        </li>
                        <li class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center group-hover:bg-blue-900 group-hover:text-white transition-all">
                                <i class="fas fa-map-marked-alt text-sm"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-500 uppercase italic">Surat Pengantar RT/RW</span>
                        </li>
                        <li class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center group-hover:bg-blue-900 group-hover:text-white transition-all">
                                <i class="fas fa-camera text-sm"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-500 uppercase italic">Foto Lokasi/Tempat Usaha</span>
                        </li>
                    </ul>
                </div>

                {{-- Card Info KUR --}}
                <div class="bg-gradient-to-br from-blue-900 to-blue-800 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/5 rounded-full"></div>
                    <div class="relative z-10">
                        <i class="fas fa-briefcase text-orange-400 text-3xl mb-6"></i>
                        <h5 class="text-lg font-black uppercase italic mb-3">Kegunaan SKU</h5>
                        <p class="text-[11px] text-blue-200 leading-relaxed font-medium">
                            SKU merupakan syarat utama bagi pelaku UMKM di Desa Camplong II untuk mendapatkan akses permodalan perbankan (KUR), izin lokasi, serta pendataan bantuan usaha dari Pemerintah Pusat.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById("signature-pad");
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)', // Transparan
            penColor: 'rgb(30, 58, 138)' // Warna biru 900 biar senada dengan tema
        });

        // Handle ukuran canvas agar responsif
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        const form = document.querySelector('form');
        const signatureInput = document.getElementById('tanda_tangan');
        const clearBtn = document.getElementById('clear-signature');

        // Hapus TTD
        clearBtn.addEventListener('click', () => {
            signaturePad.clear();
            signatureInput.value = "";
        });

        // Masukkan TTD ke input hidden saat form disubmit
        form.addEventListener('submit', function(e) {
            if (signaturePad.isEmpty()) {
                e.preventDefault();
                alert("Silakan bubuhkan tanda tangan terlebih dahulu.");
            } else {
                const dataURL = signaturePad.toDataURL();
                signatureInput.value = dataURL;
            }
        });
    });
</script>
@endsection