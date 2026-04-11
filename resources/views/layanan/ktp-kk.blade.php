@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        {{-- Dekorasi Grid --}}
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 30px 30px;"></div>
        
        <div class="relative z-10">
            <span class="text-orange-400 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Identitas Kependudukan</span>
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter">Layanan KTP & Kartu Keluarga</h1>
            <p class="text-blue-300 mt-4 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">Desa Camplong II • Kabupaten Kupang</p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-6xl mx-auto px-6 -mt-32 relative z-30">
        
        {{-- Alert Notifikasi --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-500 text-white rounded-[2rem] font-bold text-sm shadow-xl shadow-green-500/20 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            {{-- Form Section --}}
            <div class="lg:col-span-7">
                <div class="bg-white rounded-[3.5rem] p-10 md:p-14 shadow-2xl shadow-blue-900/10 border border-white">
                    <div class="flex items-center gap-5 mb-10 border-b border-slate-100 pb-8">
                        <div class="w-14 h-14 bg-blue-900 rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <i class="fas fa-id-card text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-blue-900 font-black uppercase text-sm italic">Formulir Identitas</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Permohonan dokumen kependudukan baru/revisi</p>
                        </div>
                    </div>

                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                        @csrf
                        <input type="hidden" name="layanan_id" value="{{ $layanan->id }}">

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Jenis Pengajuan</label>
                            <select name="jenis_pengajuan" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                                <option value="">Pilih Dokumen</option>
                                <option value="KTP Baru">KTP Baru (Pemula 17 Thn)</option>
                                <option value="KTP Rusak/Hilang">KTP Rusak / Hilang</option>
                                <option value="KK Baru">KK Baru (Pindah/Menikah)</option>
                                <option value="Revisi KK">Revisi Data Kartu Keluarga</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nama Lengkap Sesuai Ijazah/KTP</label>
                            <input type="text" name="nama_lengkap" value="{{ Auth::user()->name }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">NIK</label>
                                <input type="number" name="nik" value="{{ Auth::user()->nik }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nomor KK (Jika Ada)</label>
                                <input type="number" name="no_kk" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Alasan Pengajuan / Keterangan</label>
                            <textarea name="keterangan" rows="3" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Contoh: Perubahan gelar pendidikan, KTP hilang di jalan, atau baru menikah..." required></textarea>
                        </div>

                        {{-- Bagian Upload --}}
                        <div class="pt-8 border-t border-slate-100">
                            <h4 class="text-blue-900 font-black uppercase text-[10px] mb-6 italic tracking-widest flex items-center gap-2">
                                <i class="fas fa-camera text-orange-500"></i> Unggah Dokumen Pendukung
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Foto KK Lama / Ijazah</label>
                                    <input type="file" name="lampiran_file[dokumen_utama]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Foto Surat Kehilangan (Jika Hilang)</label>
                                    <input type="file" name="lampiran_file[surat_hilang]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100">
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
                            <i class="fas fa-save text-xs"></i>
                            Ajukan Permohonan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-[3rem] p-10 shadow-xl shadow-blue-900/5 border border-slate-50 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-[4rem]"></div>
                    <h4 class="text-blue-900 font-[900] uppercase text-[11px] mb-8 tracking-[0.2em] italic border-l-4 border-orange-500 pl-4 relative z-10">Alur Proses</h4>
                    
                    <div class="space-y-8 relative z-10">
                        <div class="flex gap-4">
                            <span class="text-2xl font-black text-slate-100">01</span>
                            <div>
                                <p class="text-[10px] font-black text-blue-900 uppercase italic">Input Data Online</p>
                                <p class="text-[10px] text-slate-400 font-bold leading-relaxed">Warga mengisi formulir dan mengunggah berkas melalui portal ini.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="text-2xl font-black text-slate-100">02</span>
                            <div>
                                <p class="text-[10px] font-black text-blue-900 uppercase italic">Verifikasi Desa</p>
                                <p class="text-[10px] text-slate-400 font-bold leading-relaxed">Admin desa memeriksa kelengkapan berkas secara digital.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="text-2xl font-black text-slate-100">03</span>
                            <div>
                                <p class="text-[10px] font-black text-blue-900 uppercase italic">Penerbitan Pengantar</p>
                                <p class="text-[10px] text-slate-400 font-bold leading-relaxed">Surat pengantar diterbitkan untuk dibawa ke Dukcapil/Kecamatan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-900 rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden">
                    <i class="fas fa-info-circle absolute -right-4 -top-4 text-white/10 text-9xl"></i>
                    <h5 class="text-sm font-black uppercase italic mb-4">Catatan</h5>
                    <p class="text-[10px] text-blue-200 leading-relaxed font-bold italic">
                        Perekaman KTP-el bagi pemula dilakukan di Kantor Camat atau Dukcapil Kabupaten Kupang. Desa hanya menerbitkan surat pengantar untuk validasi data.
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