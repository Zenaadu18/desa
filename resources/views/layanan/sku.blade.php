@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<x-layanan.form-shell
    eyebrow="Pelayanan Ekonomi & UMKM"
    title="Surat Keterangan Usaha (SKU)"
    subtitle="Legalisasi usaha mikro dan perdagangan warga Desa Camplong II"
    icon="fa-store"
    submit-label="Kirim Pengajuan SKU"
    :layanan-id="$layanan->id"
    note-title="Keperluan Perbankan & Izin"
    note-text="SKU dapat digunakan sebagai syarat pengajuan KUR/pembiayaan usaha maupun perizinan usaha tingkat kecamatan."
    :checklist="[
        'Fotokopi KTP pemilik usaha',
        'Fotokopi Kartu Keluarga (KK)',
        'Surat pengantar RT/RW',
        'Dokumentasi foto lokasi usaha',
    ]"
>
    <div>
        <label for="sku_no_hp" class="civic-label">Nomor HP / WhatsApp <span class="text-rose-600">*</span></label>
        <input id="sku_no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" autocomplete="tel"
            class="civic-input tabular-nums" placeholder="08xxxxxxxxxx" required>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="sku_nama_pemilik" class="civic-label">Nama Pemilik <span class="text-rose-600">*</span></label>
            <input id="sku_nama_pemilik" type="text" name="nama_pemilik"
                value="{{ old('nama_pemilik', Auth::user()->name ?? '') }}" autocomplete="name"
                class="civic-input" placeholder="Sesuai KTP" required>
        </div>
        <div>
            <label for="sku_nik_pemilik" class="civic-label">NIK Pemilik <span class="text-rose-600">*</span></label>
            <input id="sku_nik_pemilik" type="text" name="nik_pemilik"
                value="{{ old('nik_pemilik', Auth::user()->nik ?? '') }}" inputmode="numeric" maxlength="16"
                class="civic-input tabular-nums" placeholder="16 digit NIK" required>
        </div>
    </div>

    <div>
        <label for="sku_nama_usaha" class="civic-label">Nama Usaha / Dagang <span class="text-rose-600">*</span></label>
        <input id="sku_nama_usaha" type="text" name="nama_usaha" value="{{ old('nama_usaha') }}"
            class="civic-input" placeholder="Contoh: Kios Berkah Jaya" required>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="sku_bidang_usaha" class="civic-label">Bidang / Jenis Usaha <span class="text-rose-600">*</span></label>
            <select id="sku_bidang_usaha" name="bidang_usaha" class="civic-input" required>
                <option value="">Pilih Bidang</option>
                <option value="Perdagangan" @selected(old('bidang_usaha') == 'Perdagangan')>Perdagangan / Sembako</option>
                <option value="Kuliner" @selected(old('bidang_usaha') == 'Kuliner')>Kuliner / Makanan</option>
                <option value="Jasa" @selected(old('bidang_usaha') == 'Jasa')>Jasa / Service</option>
                <option value="Pertanian" @selected(old('bidang_usaha') == 'Pertanian')>Pertanian / Peternakan</option>
                <option value="Kerajinan" @selected(old('bidang_usaha') == 'Kerajinan')>Kerajinan / Industri Rumah Tangga</option>
            </select>
        </div>
        <div>
            <label for="sku_lama_usaha" class="civic-label">Lama Usaha <span class="text-rose-600">*</span></label>
            <input id="sku_lama_usaha" type="text" name="lama_usaha" value="{{ old('lama_usaha') }}"
                class="civic-input" placeholder="Contoh: 2 Tahun" required>
        </div>
    </div>

    <div>
        <label for="sku_alamat_usaha" class="civic-label">Alamat Lokasi Usaha <span class="text-rose-600">*</span></label>
        <textarea id="sku_alamat_usaha" name="alamat_usaha" rows="3" class="civic-input"
            placeholder="Alamat lengkap lokasi usaha dijalankan" required>{{ old('alamat_usaha') }}</textarea>
    </div>

    <div class="pt-5 border-t border-slate-200">
        <h3 class="text-xs font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fas fa-file-upload text-amber-600" aria-hidden="true"></i>
            <span>Unggah Dokumentasi Usaha (Maks. 5MB per file)</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-layanan.file-field name="lampiran_file[ktp_pemilik]" label="Foto KTP Pemilik" :required="true" />
            <x-layanan.file-field name="lampiran_file[kk_pemilik]" label="Foto KK Pemilik" :required="true" />
            <x-layanan.file-field name="lampiran_file[surat_pengantar]" label="Surat Pengantar RT/RW" :required="true" />
            <x-layanan.file-field name="lampiran_file[foto_usaha]" label="Foto Lokasi Usaha" :required="true" />
        </div>
    </div>
</x-layanan.form-shell>
@endsection
