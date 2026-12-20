@php
    $p = $penduduk ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="f-nik" class="civic-label">NIK (16 Digit) *</label>
        <input id="f-nik" type="text" name="nik" maxlength="16" required value="{{ old('nik', $p?->nik) }}" class="civic-input font-mono">
    </div>
    <div>
        <label for="f-kk" class="civic-label">Nomor KK (16 Digit)</label>
        <input id="f-kk" type="text" name="no_kk" maxlength="16" value="{{ old('no_kk', $p?->no_kk) }}" class="civic-input font-mono">
    </div>
    <div>
        <label for="f-nama" class="civic-label">Nama Lengkap *</label>
        <input id="f-nama" type="text" name="nama" required value="{{ old('nama', $p?->nama) }}" class="civic-input">
    </div>
    <div>
        <label for="f-jk" class="civic-label">Jenis Kelamin *</label>
        <select id="f-jk" name="jenis_kelamin" required class="civic-input">
            <option value="L" @selected(old('jenis_kelamin', $p?->jenis_kelamin) === 'L')>Laki-laki (L)</option>
            <option value="P" @selected(old('jenis_kelamin', $p?->jenis_kelamin) === 'P')>Perempuan (P)</option>
        </select>
    </div>
    <div>
        <label for="f-tpl" class="civic-label">Tempat Lahir</label>
        <input id="f-tpl" type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $p?->tempat_lahir) }}" class="civic-input">
    </div>
    <div>
        <label for="f-tgl" class="civic-label">Tanggal Lahir</label>
        <input id="f-tgl" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $p?->tanggal_lahir?->format('Y-m-d')) }}" class="civic-input">
    </div>
    <div>
        <label for="f-dusun" class="civic-label">Dusun</label>
        <select id="f-dusun" name="dusun" class="civic-input">
            <option value="">-- Pilih Dusun --</option>
            @foreach($dusunList as $dsn)
                <option value="{{ $dsn }}" @selected(old('dusun', $p?->dusun) === $dsn)>{{ $dsn }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="f-rw" class="civic-label">RW</label>
            <input id="f-rw" type="text" name="rw" value="{{ old('rw', $p?->rw) }}" class="civic-input">
        </div>
        <div>
            <label for="f-rt" class="civic-label">RT</label>
            <input id="f-rt" type="text" name="rt" value="{{ old('rt', $p?->rt) }}" class="civic-input">
        </div>
    </div>
    <div>
        <label for="f-agama" class="civic-label">Agama</label>
        <input id="f-agama" type="text" name="agama" value="{{ old('agama', $p?->agama) }}" class="civic-input">
    </div>
    <div>
        <label for="f-pend" class="civic-label">Pendidikan</label>
        <input id="f-pend" type="text" name="pendidikan" value="{{ old('pendidikan', $p?->pendidikan) }}" class="civic-input">
    </div>
    <div>
        <label for="f-etnis" class="civic-label">Etnis / Suku</label>
        <input id="f-etnis" type="text" name="etnis" value="{{ old('etnis', $p?->etnis) }}" class="civic-input">
    </div>
    <div>
        <label for="f-pek" class="civic-label">Pekerjaan</label>
        <input id="f-pek" type="text" name="pekerjaan" value="{{ old('pekerjaan', $p?->pekerjaan) }}" class="civic-input">
    </div>
</div>

<div class="pt-4 border-t border-slate-100">
    <p class="civic-label mb-2">Indikator Kesehatan &amp; Bantuan Sosial</p>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
        @foreach([
            'is_miskin' => 'Kurang Mampu',
            'punya_bpjs' => 'Peserta BPJS',
            'is_stunting' => 'Stunting',
            'is_gizi_buruk' => 'Gizi Buruk',
            'penerima_pkh' => 'Penerima PKH',
            'penerima_bpnt' => 'Penerima BPNT',
            'penerima_blt_dd' => 'Penerima BLT-DD',
        ] as $field => $label)
            <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
                <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $p?->$field))>
                <span class="font-medium text-slate-700">{{ $label }}</span>
            </label>
        @endforeach
    </div>
</div>

<div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label for="f-status" class="civic-label">Status Kependudukan *</label>
        <select id="f-status" name="status_dasar" required class="civic-input">
            <option value="hidup" @selected(old('status_dasar', $p?->status_dasar ?? 'hidup') === 'hidup')>Hidup</option>
            <option value="meninggal" @selected(old('status_dasar', $p?->status_dasar) === 'meninggal')>Meninggal</option>
            <option value="pindah" @selected(old('status_dasar', $p?->status_dasar) === 'pindah')>Pindah</option>
        </select>
    </div>
    <div>
        <label for="f-tgl-peristiwa" class="civic-label">Tanggal Peristiwa</label>
        <input id="f-tgl-peristiwa" type="date" name="tanggal_peristiwa" value="{{ old('tanggal_peristiwa', $p?->tanggal_peristiwa?->format('Y-m-d')) }}" class="civic-input">
    </div>
    <div>
        <label for="f-ket" class="civic-label">Keterangan</label>
        <input id="f-ket" type="text" name="keterangan" value="{{ old('keterangan', $p?->keterangan) }}" class="civic-input">
    </div>
</div>

