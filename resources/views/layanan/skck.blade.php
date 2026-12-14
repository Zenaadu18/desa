@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<x-layanan.form-shell
    eyebrow="Administrasi Hukum & Kamtibmas"
    title="Pengantar SKCK"
    subtitle="Surat Keterangan Catatan Kepolisian — Desa Camplong II"
    icon="fa-user-shield"
    submit-label="Ajukan Pengantar SKCK"
    :layanan-id="$layanan->id"
    note-title="Masa Berlaku Surat"
    note-text="Surat pengantar dari Desa Camplong II berlaku selama 30 hari sejak diterbitkan. Segera lanjutkan proses ke Polsek terdekat."
    :checklist="[
        'Fotokopi KTP & KK (2 lembar)',
        'Pas foto 4x6 latar belakang merah (4 lembar)',
        'Surat pengantar RT/RW setempat',
    ]"
>
    <x-layanan.identity-fields />

    <div>
        <label for="skck_keperluan" class="civic-label">Keperluan SKCK <span class="text-rose-600">*</span></label>
        <select id="skck_keperluan" name="keperluan" class="civic-input" required>
            <option value="">Pilih Keperluan</option>
            <option value="Melamar Pekerjaan" @selected(old('keperluan') == 'Melamar Pekerjaan')>Melamar Pekerjaan (Swasta)</option>
            <option value="CPNS/PPPK" @selected(old('keperluan') == 'CPNS/PPPK')>Pendaftaran CPNS / PPPK</option>
            <option value="TNI/POLRI" @selected(old('keperluan') == 'TNI/POLRI')>Pendaftaran TNI / POLRI</option>
            <option value="Pendidikan" @selected(old('keperluan') == 'Pendidikan')>Melanjutkan Pendidikan / Kuliah</option>
            <option value="Menikah" @selected(old('keperluan') == 'Menikah')>Persyaratan Menikah</option>
            <option value="Lainnya" @selected(old('keperluan') == 'Lainnya')>Lainnya</option>
        </select>
    </div>

    <div class="pt-5 border-t border-slate-200">
        <h3 class="text-xs font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fas fa-file-upload text-amber-600" aria-hidden="true"></i>
            <span>Unggah Berkas Syarat (Maks. 5MB per file)</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-layanan.file-field name="lampiran_file[ktp]" label="Scan KTP" :required="true" />
            <x-layanan.file-field name="lampiran_file[kk]" label="Scan KK" :required="true" />
            <x-layanan.file-field name="lampiran_file[pas_foto]" label="Pas Foto 4x6" :required="true" />
            <x-layanan.file-field name="lampiran_file[surat_pengantar]" label="Surat Pengantar RT/RW" :required="true" />
        </div>
    </div>
</x-layanan.form-shell>
@endsection
