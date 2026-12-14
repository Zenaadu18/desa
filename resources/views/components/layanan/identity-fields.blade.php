@props([
    'includeAlamat' => true,
    'includeTtl' => true,
])

<div class="space-y-5">
    <div>
        <label for="field_no_hp" class="civic-label">
            Nomor HP / WhatsApp <span class="text-rose-600">*</span>
        </label>
        <input id="field_no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}"
            autocomplete="tel" inputmode="tel"
            class="civic-input tabular-nums"
            placeholder="08xxxxxxxxxx" required>
    </div>

    <div>
        <label for="field_nama_lengkap" class="civic-label">
            Nama Lengkap <span class="text-rose-600">*</span>
        </label>
        <input id="field_nama_lengkap" type="text" name="nama_lengkap"
            value="{{ old('nama_lengkap', Auth::user()->name ?? '') }}"
            autocomplete="name"
            class="civic-input"
            placeholder="Sesuai KTP" required>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="field_nik" class="civic-label">
                NIK (16 Digit) <span class="text-rose-600">*</span>
            </label>
            <input id="field_nik" type="text" name="nik"
                value="{{ old('nik', Auth::user()->nik ?? '') }}"
                inputmode="numeric" pattern="[0-9]{16}" maxlength="16"
                class="civic-input tabular-nums"
                placeholder="16 digit NIK" required>
        </div>

        @if($includeTtl)
            <div>
                <label for="field_ttl" class="civic-label">
                    Tempat & Tanggal Lahir <span class="text-rose-600">*</span>
                </label>
                <input id="field_ttl" type="text" name="ttl" value="{{ old('ttl') }}"
                    class="civic-input"
                    placeholder="Contoh: Kupang, 01-01-2000" required>
            </div>
        @endif
    </div>

    @if($includeAlamat)
        <div>
            <label for="field_alamat" class="civic-label">
                Alamat Domisili <span class="text-rose-600">*</span>
            </label>
            <textarea id="field_alamat" name="alamat" rows="3"
                autocomplete="street-address"
                class="civic-input"
                placeholder="Dusun, RT/RW, Desa Camplong II" required>{{ old('alamat') }}</textarea>
        </div>
    @endif
</div>

