@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Suara Warga Desa Camplong II"
        title="Pusat Laporan & Pengaduan"
        subtitle="Sampaikan keluhan, kerusakan fasilitas, atau aspirasi Anda agar segera ditindaklanjuti perangkat desa."
        tone="rose"
        :breadcrumbs="[['label' => 'Pengaduan Warga']]"
    />

    <div class="civic-container -mt-12 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <div class="lg:col-span-7">
                <div class="civic-card p-6 sm:p-8">
                    <div class="flex items-start gap-4 pb-6 mb-6 border-b border-slate-200">
                        <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
                            <i class="fas fa-bullhorn" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Formulir Pengaduan</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Isi detail kejadian secara jelas dan sertakan foto bukti bila ada.</p>
                        </div>
                    </div>

                    <form action="{{ route('layanan.lapor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="lapor_nama" class="civic-label">Nama Pelapor <span class="text-rose-600">*</span></label>
                                <input id="lapor_nama" type="text" name="nama_pelapor" value="{{ old('nama_pelapor', Auth::user()->name ?? '') }}"
                                    autocomplete="name" class="civic-input" placeholder="Nama lengkap Anda" required>
                            </div>
                            <div>
                                <label for="lapor_hp" class="civic-label">Nomor HP / WhatsApp</label>
                                <input id="lapor_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}"
                                    autocomplete="tel" class="civic-input tabular-nums" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div>
                            <label for="lapor_judul" class="civic-label">Judul Laporan <span class="text-rose-600">*</span></label>
                            <input id="lapor_judul" type="text" name="judul" value="{{ old('judul') }}"
                                class="civic-input" placeholder="Contoh: Lampu jalan padam di Dusun II" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="lapor_kategori" class="civic-label">Kategori Laporan <span class="text-rose-600">*</span></label>
                                <select id="lapor_kategori" name="kategori" class="civic-input" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Infrastruktur & Jalan" @selected(old('kategori') == 'Infrastruktur & Jalan')>Infrastruktur &amp; Jalan</option>
                                    <option value="Pelayanan Administrasi" @selected(old('kategori') == 'Pelayanan Administrasi')>Pelayanan Administrasi</option>
                                    <option value="Keamanan & Ketertiban" @selected(old('kategori') == 'Keamanan & Ketertiban')>Keamanan &amp; Ketertiban</option>
                                    <option value="Bantuan Sosial" @selected(old('kategori') == 'Bantuan Sosial')>Bantuan Sosial (Bansos)</option>
                                    <option value="Lain-lain" @selected(old('kategori') == 'Lain-lain')>Lain-lain</option>
                                </select>
                            </div>
                            <div>
                                <label for="lapor_tanggal" class="civic-label">Tanggal Kejadian <span class="text-rose-600">*</span></label>
                                <input id="lapor_tanggal" type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}"
                                    class="civic-input tabular-nums" required>
                            </div>
                        </div>

                        <div>
                            <label for="lapor_isi" class="civic-label">Isi Laporan <span class="text-rose-600">*</span></label>
                            <textarea id="lapor_isi" name="isi_laporan" rows="4" class="civic-input"
                                placeholder="Jelaskan kronologi dan lokasi kejadian secara singkat dan jelas..." required>{{ old('isi_laporan') }}</textarea>
                        </div>

                        <div>
                            <label for="foto-bukti" class="civic-label">Foto Bukti (Opsional, maks. 5MB)</label>
                            <input type="file" name="foto_bukti" id="foto-bukti" accept="image/jpeg,image/png,image/jpg"
                                class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 p-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-rose-700 transition-colors">
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-rose-700 px-5 py-3.5 text-sm font-semibold text-white hover:bg-rose-800 transition-colors">
                            <i class="fas fa-paper-plane mr-2 text-xs" aria-hidden="true"></i>Kirim Laporan
                        </button>
                    </form>
                </div>
            </div>

            <aside class="lg:col-span-5 space-y-5">
                <div class="rounded-2xl bg-slate-900 text-white p-6 border border-slate-800">
                    <h3 class="text-sm font-bold text-white mb-2 flex items-center gap-2">
                        <i class="fas fa-user-shield text-rose-400" aria-hidden="true"></i>
                        <span>Perlindungan Data Pelapor</span>
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Identitas dan nomor kontak pelapor dijaga kerahasiaannya dan hanya digunakan oleh petugas desa untuk verifikasi serta tindak lanjut laporan.
                    </p>
                </div>

                <div class="civic-card p-6">
                    <h3 class="text-sm font-bold text-slate-900 mb-4">Alur Penanganan</h3>
                    <ol class="space-y-3 text-xs text-slate-600">
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-700 font-bold flex items-center justify-center shrink-0">1</span>
                            <span>Validasi dan verifikasi laporan oleh Admin Desa.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-700 font-bold flex items-center justify-center shrink-0">2</span>
                            <span>Diteruskan kepada perangkat desa atau bidang terkait.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-700 font-bold flex items-center justify-center shrink-0">3</span>
                            <span>Penanganan di lapangan dan pembaruan status laporan.</span>
                        </li>
                    </ol>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
