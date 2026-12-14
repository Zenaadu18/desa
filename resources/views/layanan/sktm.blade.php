@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<x-layanan.form-shell
    eyebrow="Pelayanan Kesejahteraan Sosial"
    title="Pengajuan SKTM"
    subtitle="Surat Keterangan Tidak Mampu — Desa Camplong II"
    icon="fa-hand-holding-heart"
    submit-label="Ajukan SKTM"
    :layanan-id="$layanan->id"
    note-title="Verifikasi Lapangan"
    note-text="Petugas desa dapat melakukan verifikasi faktual sesuai data keluarga sebelum pengesahan surat."
    :checklist="[
        'Fotokopi KTP pemohon',
        'Fotokopi Kartu Keluarga (KK)',
        'Surat pengantar RT/RW setempat',
    ]"
>
    <x-layanan.identity-fields />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="sktm_pekerjaan" class="civic-label">Pekerjaan <span class="text-rose-600">*</span></label>
            <input id="sktm_pekerjaan" type="text" name="pekerjaan" value="{{ old('pekerjaan') }}"
                class="civic-input" placeholder="Pekerjaan saat ini" required>
        </div>
        <div>
            <label for="sktm_keperluan" class="civic-label">Keperluan SKTM <span class="text-rose-600">*</span></label>
            <select id="sktm_keperluan" name="keperluan" class="civic-input" required>
                <option value="">Pilih Keperluan</option>
                <option value="Beasiswa Pendidikan" @selected(old('keperluan') == 'Beasiswa Pendidikan')>Keringanan / Beasiswa Pendidikan</option>
                <option value="Kesehatan" @selected(old('keperluan') == 'Kesehatan')>Keringanan Biaya Kesehatan (RS / BPJS)</option>
                <option value="Bantuan Sosial" @selected(old('keperluan') == 'Bantuan Sosial')>Pengajuan Bantuan Sosial (Bansos)</option>
                <option value="Lainnya" @selected(old('keperluan') == 'Lainnya')>Lainnya</option>
            </select>
        </div>
    </div>

    <div class="pt-5 border-t border-slate-200">
        <h3 class="text-xs font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fas fa-file-upload text-amber-600" aria-hidden="true"></i>
            <span>Unggah Dokumen Syarat (Maks. 5MB per file)</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-layanan.file-field name="lampiran_file[ktp]" label="Scan KTP Asli" :required="true" />
            <x-layanan.file-field name="lampiran_file[kk]" label="Scan KK Asli" :required="true" />
            <x-layanan.file-field name="lampiran_file[surat_pengantar]" label="Surat Pengantar RT/RW" />
            <x-layanan.file-field name="lampiran_file[foto_rumah]" label="Foto Kondisi Rumah (Opsional)" />
        </div>
    </div>
</x-layanan.form-shell>
@endsection
