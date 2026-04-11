@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <span class="text-orange-400 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Pencatatan Sipil Desa</span>
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter">Layanan Akta & Catatan Sipil</h1>
            <p class="text-blue-300 mt-4 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">Pelayanan Administrasi Warga Desa Camplong II</p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-6xl mx-auto px-6 -mt-32 relative z-30">
        
        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-500 text-white rounded-[2rem] font-bold text-sm shadow-xl shadow-green-500/20 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-6 bg-red-500 text-white rounded-[2rem] font-bold text-sm shadow-xl shadow-red-500/20">
                <p class="mb-2 uppercase italic tracking-wider font-black">Terjadi Kesalahan:</p>
                <ul class="list-disc ml-5 font-medium opacity-90 text-[11px]">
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
                    <div class="flex items-center gap-5 mb-10 border-b border-slate-100 pb-8">
                        <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-900 shadow-sm">
                            <i class="fas fa-file-medical text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-blue-900 font-black uppercase text-sm italic">Formulir Permohonan Akta</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Lengkapi data untuk penerbitan surat pengantar</p>
                        </div>
                    </div>

                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                        @csrf
                        {{-- Hidden ID Layanan --}}
                        <input type="hidden" name="layanan_id" value="{{ $layanan->id }}">
                        
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Jenis Akta yang Diajukan</label>
                            <select name="jenis_akta" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                                <option value="">Pilih Jenis Akta</option>
                                <option value="Akta Kelahiran" {{ old('jenis_akta') == 'Akta Kelahiran' ? 'selected' : '' }}>Akta Kelahiran (Baru/Hilang)</option>
                                <option value="Akta Kematian" {{ old('jenis_akta') == 'Akta Kematian' ? 'selected' : '' }}>Akta Kematian</option>
                                <option value="Akta Perkawinan" {{ old('jenis_akta') == 'Akta Perkawinan' ? 'selected' : '' }}>Akta Perkawinan (Non-Muslim)</option>
                                <option value="Akta Perceraian" {{ old('jenis_akta') == 'Akta Perceraian' ? 'selected' : '' }}>Akta Perceraian</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nama Subjek (Ybs)</label>
                                <input type="text" name="nama_subjek" value="{{ old('nama_subjek') }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Nama orang yang bersangkutan" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Tanggal Peristiwa</label>
                                <input type="date" name="tanggal_peristiwa" value="{{ old('tanggal_peristiwa') }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nama Pelapor / Orang Tua</label>
                            <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor', Auth::user()->name) }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Nama lengkap pelapor" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="3" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Contoh: Lokasi kelahiran/kematian, rumah sakit, dll..." required>{{ old('keterangan') }}</textarea>
                        </div>

                        {{-- Unggah Berkas Digital --}}
                        <div class="pt-8 border-t border-slate-100">
                            <h4 class="text-blue-900 font-black uppercase text-[10px] mb-6 italic tracking-widest flex items-center gap-2">
                                <i class="fas fa-upload text-orange-500"></i> Lampiran Pendukung (Max 2MB)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Scan Surat Ket. RS/Desa</label>
                                    <input type="file" name="lampiran_file[surat_peristiwa]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Foto Kartu Keluarga</label>
                                    <input type="file" name="lampiran_file[kk_lampiran]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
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
                            Kirim Pengajuan Akta
                        </button>
                    </form>
                </div>
            </div>

            {{-- Sidebar Info (Kanan) --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Syarat Akta Kelahiran --}}
                <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-blue-900/5 border border-slate-50">
                    <h4 class="text-blue-900 font-black uppercase text-[10px] mb-6 tracking-widest flex items-center gap-2 italic">
                        <span class="w-2 h-2 bg-orange-500 rounded-full"></span> Syarat Akta Kelahiran
                    </h4>
                    <ul class="text-[10px] text-slate-500 space-y-3 font-bold uppercase italic leading-loose">
                        <li>• Surat Keterangan Lahir (RS/Bidan)</li>
                        <li>• Fotokopi Buku Nikah / Akta Perkawinan</li>
                        <li>• Fotokopi KTP Orang Tua & 2 Saksi</li>
                        <li>• Fotokopi Kartu Keluarga</li>
                    </ul>
                </div>

                {{-- Syarat Akta Kematian --}}
                <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-blue-900/5 border border-slate-50">
                    <h4 class="text-blue-900 font-black uppercase text-[10px] mb-6 tracking-widest flex items-center gap-2 italic">
                        <span class="w-2 h-2 bg-blue-900 rounded-full"></span> Syarat Akta Kematian
                    </h4>
                    <ul class="text-[10px] text-slate-500 space-y-3 font-bold uppercase italic leading-loose">
                        <li>• Surat Keterangan Kematian (RS/Desa)</li>
                        <li>• KTP & KK Asli yang Meninggal Dunia</li>
                        <li>• Fotokopi KTP Pelapor & 2 Saksi</li>
                    </ul>
                </div>

                {{-- Catatan Penting --}}
                <div class="bg-orange-500 rounded-[2.5rem] p-8 text-white shadow-xl shadow-orange-500/20">
                    <h5 class="text-xs font-black uppercase italic mb-2">Informasi</h5>
                    <p class="text-[10px] leading-relaxed opacity-90 font-medium italic">
                        Pelaporan kelahiran sebaiknya dilakukan maksimal 60 hari sejak peristiwa. Pelaporan kematian sangat penting untuk pemutakhiran data Bansos & DPT Pemilu.
                    </p>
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