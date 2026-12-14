@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<x-layanan.form-shell
    eyebrow="Administrasi Kependudukan"
    title="Pengantar KTP & Kartu Keluarga"
    subtitle="Permohonan pengantar pembuatan, pembaruan, atau perubahan data KTP/KK"
    icon="fa-id-card"
    submit-label="Ajukan Permohonan KTP/KK"
    :layanan-id="$layanan->id"
    note-title="Pengambilan Surat Pengantar"
    note-text="Surat pengantar dari desa selanjutnya dibawa ke Dinas Dukcapil atau Kecamatan sesuai jenis permohonan."
    :checklist="[
        'Surat pengantar RT/RW setempat',
        'Fotokopi KK lama / ijazah (untuk revisi data)',
        'Surat keterangan kehilangan kepolisian (jika hilang)',
    ]"
>
    <div>
        <label for="ktp_no_hp" class="civic-label">Nomor HP / WhatsApp <span class="text-rose-600">*</span></label>
        <input id="ktp_no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" autocomplete="tel"
            class="civic-input tabular-nums" placeholder="08xxxxxxxxxx" required>
    </div>

    <div>
        <label for="ktp_jenis_pengajuan" class="civic-label">Jenis Pengajuan <span class="text-rose-600">*</span></label>
        <select id="ktp_jenis_pengajuan" name="jenis_pengajuan" class="civic-input" required>
            <option value="">Pilih Dokumen</option>
            <option value="KTP Baru" @selected(old('jenis_pengajuan') == 'KTP Baru')>KTP Baru (Pemula 17 Tahun)</option>
            <option value="KTP Rusak/Hilang" @selected(old('jenis_pengajuan') == 'KTP Rusak/Hilang')>KTP Rusak / Hilang</option>
            <option value="KK Baru" @selected(old('jenis_pengajuan') == 'KK Baru')>KK Baru (Pindah / Menikah)</option>
            <option value="Revisi KK" @selected(old('jenis_pengajuan') == 'Revisi KK')>Revisi Data Kartu Keluarga</option>
        </select>
    </div>

    <div>
        <label for="ktp_nama_lengkap" class="civic-label">Nama Lengkap Sesuai Ijazah / KTP <span class="text-rose-600">*</span></label>
        <input id="ktp_nama_lengkap" type="text" name="nama_lengkap"
            value="{{ old('nama_lengkap', Auth::user()->name ?? '') }}" autocomplete="name"
            class="civic-input" required>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="ktp_nik" class="civic-label">NIK <span class="text-rose-600">*</span></label>
            <input id="ktp_nik" type="text" name="nik"
                value="{{ old('nik', Auth::user()->nik ?? '') }}" inputmode="numeric" maxlength="16"
                class="civic-input tabular-nums" required>
        </div>
        <div>
            <label for="ktp_no_kk" class="civic-label">Nomor KK (Jika Ada)</label>
            <input id="ktp_no_kk" type="text" name="no_kk" value="{{ old('no_kk') }}"
                inputmode="numeric" maxlength="16"
                class="civic-input tabular-nums" placeholder="16 digit nomor KK">
        </div>
    </div>

    <div>
        <label for="ktp_keterangan" class="civic-label">Alasan Pengajuan / Keterangan <span class="text-rose-600">*</span></label>
        <textarea id="ktp_keterangan" name="keterangan" rows="3" class="civic-input"
            placeholder="Contoh: Perubahan gelar pendidikan, KTP hilang, atau pembuatan KK baru..." required>{{ old('keterangan') }}</textarea>
    </div>

    <div class="pt-5 border-t border-slate-200">
        <h3 class="text-xs font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fas fa-file-upload text-amber-600" aria-hidden="true"></i>
            <span>Unggah Dokumen Pendukung (Maks. 5MB per file)</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-layanan.file-field name="lampiran_file[surat_pengantar]" label="Surat Pengantar RT/RW" :required="true" />
            <x-layanan.file-field name="lampiran_file[dokumen_utama]" label="Foto KK Lama / Ijazah" :required="true" />
            <x-layanan.file-field name="lampiran_file[surat_hilang]" label="Surat Kehilangan (Jika Hilang)" />
            <x-layanan.file-field name="lampiran_file[pas_foto]" label="Pas Foto 3x4 (Opsional)" />
        </div>
    </div>
</x-layanan.form-shell>
@endsection
