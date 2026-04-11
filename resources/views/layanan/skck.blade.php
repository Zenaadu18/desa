@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        {{-- Efek Cahaya Dekoratif --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-blue-500/10 via-transparent to-transparent"></div>
        
        <div class="relative z-10">
            <span class="text-orange-400 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Administrasi Hukum & Kamtibmas</span>
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter">Pengantar SKCK</h1>
            <p class="text-blue-300 mt-4 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">Surat Keterangan Catatan Kepolisian • Desa Camplong II</p>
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
                        <div class="w-14 h-14 bg-blue-900 rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <i class="fas fa-user-shield text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-blue-900 font-black uppercase text-sm italic">Identitas Pemohon</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Pastikan data sesuai dengan KTP asli</p>
                        </div>
                    </div>

                    {{-- Form Start --}}
                    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                        @csrf
                        {{-- Hidden ID Layanan --}}
                        <input type="hidden" name="layanan_id" value="{{ $layanan->id }}">

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', Auth::user()->name) }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Masukkan nama lengkap Anda" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">NIK (KTP)</label>
                                <input type="number" name="nik" value="{{ old('nik', Auth::user()->nik) }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="16 Digit NIK" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Tempat & Tgl Lahir</label>
                                <input type="text" name="ttl" value="{{ old('ttl') }}" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Contoh: Kupang, 01-01-2000" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Keperluan SKCK</label>
                            <select name="keperluan" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" required>
                                <option value="">Pilih Keperluan</option>
                                <option value="Melamar Pekerjaan" {{ old('keperluan') == 'Melamar Pekerjaan' ? 'selected' : '' }}>Melamar Pekerjaan (Swasta)</option>
                                <option value="CPNS/PPPK" {{ old('keperluan') == 'CPNS/PPPK' ? 'selected' : '' }}>Pendaftaran CPNS / PPPK</option>
                                <option value="TNI/POLRI" {{ old('keperluan') == 'TNI/POLRI' ? 'selected' : '' }}>Pendaftaran TNI / POLRI</option>
                                <option value="Pendidikan" {{ old('keperluan') == 'Pendidikan' ? 'selected' : '' }}>Melanjutkan Pendidikan / Kuliah</option>
                                <option value="Menikah" {{ old('keperluan') == 'Menikah' ? 'selected' : '' }}>Persyaratan Menikah</option>
                                <option value="Lainnya" {{ old('keperluan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-5">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" class="w-full px-7 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900" placeholder="Alamat sesuai domisili saat ini..." required>{{ old('alamat') }}</textarea>
                        </div>

                        {{-- Bagian Upload Berkas (Digital) --}}
                        <div class="pt-8 border-t border-slate-100">
                            <h4 class="text-blue-900 font-black uppercase text-[10px] mb-6 italic tracking-widest flex items-center gap-2">
                                <i class="fas fa-file-upload text-orange-500"></i> Unggah Scan Berkas (Max 2MB)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Scan KTP</label>
                                    <input type="file" name="lampiran_file[ktp]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase text-slate-400 ml-5">Pas Foto 4x6</label>
                                    <input type="file" name="lampiran_file[pas_foto]" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100" required>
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
                            <i class="fas fa-check-circle text-xs"></i>
                            Ajukan Pengantar SKCK
                        </button>
                    </form>
                </div>
            </div>

            {{-- Info Section (Kanan) --}}
            <div class="lg:col-span-5 space-y-6">
                {{-- Persyaratan --}}
                <div class="bg-white rounded-[3rem] p-10 shadow-xl shadow-blue-900/5 border border-slate-50">
                    <h4 class="text-blue-900 font-[900] uppercase text-[11px] mb-8 tracking-[0.2em] italic border-l-4 border-orange-500 pl-4">Berkas Fisik</h4>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 group hover:bg-blue-900 transition-all cursor-default">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm group-hover:text-blue-900">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-500 uppercase italic group-hover:text-white">Fotokopi KTP & KK (2 Lembar)</span>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 group hover:bg-blue-900 transition-all cursor-default">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm group-hover:text-blue-900">
                                <i class="fas fa-image"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-500 uppercase italic group-hover:text-white">Pas Foto 4x6 Background Merah (4 Lembar)</span>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 group hover:bg-blue-900 transition-all cursor-default">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm group-hover:text-blue-900">
                                <i class="fas fa-home"></i>
                            </div>
                            <span class="text-[10px] font-black text-slate-500 uppercase italic group-hover:text-white">Surat Pengantar RT/RW</span>
                        </div>
                    </div>
                </div>

                {{-- Alert Info --}}
                <div class="bg-orange-500 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-xl shadow-orange-500/20">
                    <i class="fas fa-shield-alt absolute -right-4 -bottom-4 text-white/20 text-8xl"></i>
                    <h5 class="text-sm font-black uppercase italic mb-3">Catatan Petugas</h5>
                    <p class="text-[11px] text-orange-50 leading-relaxed font-medium">
                        Surat pengantar dari Desa Camplong II berlaku selama **30 hari** sejak tanggal diterbitkan. Pastikan Anda segera mengurusnya ke Polsek terdekat.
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