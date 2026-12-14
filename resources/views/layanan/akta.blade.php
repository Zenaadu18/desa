@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<x-layanan.form-shell
    eyebrow="Pencatatan Sipil"
    title="Pengajuan Pengantar Akta"
    subtitle="Akta Kelahiran, Akta Kematian, Akta Perkawinan, dan Akta Perceraian"
    icon="fa-file-medical"
    submit-label="Kirim Pengajuan Akta"
    :layanan-id="$layanan->id"
    note-title="Verifikasi Dokumen Sipil"
    note-text="Siapkan dokumen asli (Surat Keterangan RS/Bidan, Buku Nikah, KK, KTP Saksi) saat mengambil surat pengantar di kantor desa."
    :checklist="[
        'Surat keterangan peristiwa (RS / Bidan / Desa)',
        'Fotokopi Buku Nikah / Akta Perkawinan',
        'Fotokopi KTP orang tua / yang bersangkutan & 2 saksi',
        'Fotokopi Kartu Keluarga (KK)',
    ]"
>
    <div>
        <label for="akta_no_hp" class="civic-label">Nomor HP / WhatsApp <span class="text-rose-600">*</span></label>
        <input id="akta_no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" autocomplete="tel"
            class="civic-input tabular-nums" placeholder="08xxxxxxxxxx" required>
    </div>

    <div>
        <label for="akta_jenis" class="civic-label">Jenis Akta yang Diajukan <span class="text-rose-600">*</span></label>
        <select id="akta_jenis" name="jenis_akta" class="civic-input" required>
            <option value="">Pilih Jenis Akta</option>
            <option value="Akta Kelahiran" @selected(old('jenis_akta') == 'Akta Kelahiran')>Akta Kelahiran (Baru / Hilang)</option>
            <option value="Akta Kematian" @selected(old('jenis_akta') == 'Akta Kematian')>Akta Kematian</option>
            <option value="Akta Perkawinan" @selected(old('jenis_akta') == 'Akta Perkawinan')>Akta Perkawinan (Non-Muslim)</option>
            <option value="Akta Perceraian" @selected(old('jenis_akta') == 'Akta Perceraian')>Akta Perceraian</option>
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="akta_nama_subjek" class="civic-label">Nama Subjek (Ybs) <span class="text-rose-600">*</span></label>
            <input id="akta_nama_subjek" type="text" name="nama_subjek" value="{{ old('nama_subjek') }}"
                class="civic-input" placeholder="Nama orang yang bersangkutan" required>
        </div>
        <div>
            <label for="akta_tanggal" class="civic-label">Tanggal Peristiwa <span class="text-rose-600">*</span></label>
            <input id="akta_tanggal" type="date" name="tanggal_peristiwa" value="{{ old('tanggal_peristiwa') }}"
                class="civic-input tabular-nums" required>
        </div>
    </div>

    <div>
        <label for="akta_nama_pelapor" class="civic-label">Nama Pelapor / Orang Tua <span class="text-rose-600">*</span></label>
        <input id="akta_nama_pelapor" type="text" name="nama_pelapor"
            value="{{ old('nama_pelapor', Auth::user()->name ?? '') }}" autocomplete="name"
            class="civic-input" placeholder="Nama lengkap pelapor" required>
    </div>

    <div>
        <label for="akta_keterangan" class="civic-label">Keterangan Tambahan <span class="text-rose-600">*</span></label>
        <textarea id="akta_keterangan" name="keterangan" rows="3" class="civic-input"
            placeholder="Contoh: Lokasi kelahiran/kematian, nama fasilitas kesehatan, dll." required>{{ old('keterangan') }}</textarea>
    </div>

    <div class="pt-5 border-t border-slate-200">
        <h3 class="text-xs font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fas fa-file-upload text-amber-600" aria-hidden="true"></i>
            <span>Lampiran Pendukung (Maks. 5MB per file)</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-layanan.file-field name="lampiran_file[surat_peristiwa]" label="Scan Surat Ket. RS / Desa" :required="true" />
            <x-layanan.file-field name="lampiran_file[buku_nikah]" label="Foto Buku Nikah / Akta" />
            <x-layanan.file-field name="lampiran_file[ktp_lampiran]" label="Foto KTP Ybs & Saksi" :required="true" />
            <x-layanan.file-field name="lampiran_file[kk_lampiran]" label="Foto Kartu Keluarga" :required="true" />
        </div>
    </div>
</x-layanan.form-shell>
@endsection
