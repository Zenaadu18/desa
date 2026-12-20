@extends('layouts.app')

@section('no-hero', '1')

@section('content')
<div class="bg-desa-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Layanan Mandiri Warga"
        :title="'Ajukan ' . $layanan->nama_layanan"
        :subtitle="$layanan->deskripsi ?? 'Lengkapi formulir permohonan dan unggah berkas persyaratan dengan benar.'"
        :breadcrumbs="[['label' => 'Layanan', 'url' => route('layanan.daftar')], ['label' => $layanan->nama_layanan]]"
    />

    <div class="civic-container max-w-3xl -mt-8 relative z-20">
        <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" data-loading class="civic-card p-6 sm:p-8 space-y-6">
            @csrf
            <input type="hidden" name="layanan_id" value="{{ $layanan->id }}">

            <div>
                <label for="no_hp" class="civic-label">Nomor HP / WhatsApp Aktif</label>
                <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" required maxlength="15"
                    placeholder="Contoh: 081234567890" class="civic-input">
            </div>

            <div>
                <label for="keperluan" class="civic-label">Keterangan / Keperluan Permohonan</label>
                <textarea id="keperluan" name="keperluan" rows="3" required
                    placeholder="Jelaskan keperluan pengajuan surat Anda..." class="civic-input">{{ old('keperluan') }}</textarea>
            </div>

            @php
                $persyaratanList = is_array($layanan->persyaratan)
                    ? $layanan->persyaratan
                    : (is_string($layanan->persyaratan) ? (json_decode($layanan->persyaratan, true) ?? []) : []);
            @endphp

            @if(!empty($persyaratanList))
                <div class="rounded-xl bg-desa-50 border border-desa-line p-4 space-y-3">
                    <h2 class="font-display text-xs font-bold uppercase tracking-wider text-desa-800">Berkas Persyaratan</h2>
                    @foreach($persyaratanList as $idx => $syarat)
                        @php $labelText = is_array($syarat) ? ($syarat['nama'] ?? 'Dokumen ' . ($idx + 1)) : $syarat; @endphp
                        <div>
                            <label for="lampiran_{{ $idx }}" class="civic-label">{{ $labelText }} (JPG/PNG/PDF, maks. 5MB)</label>
                            <input id="lampiran_{{ $idx }}" type="file" name="lampiran_file[{{ \Illuminate\Support\Str::slug($labelText, '_') }}]"
                                accept=".jpg,.jpeg,.png,.pdf" class="civic-input text-xs py-2">
                        </div>
                    @endforeach
                </div>
            @else
                <div>
                    <label for="lampiran_umum" class="civic-label">Lampiran Dokumen Pendukung (Opsional, JPG/PNG/PDF, maks. 5MB)</label>
                    <input id="lampiran_umum" type="file" name="lampiran_file[dokumen_pendukung]" accept=".jpg,.jpeg,.png,.pdf" class="civic-input text-xs py-2">
                </div>
            @endif

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="civic-label mb-0">Tanda Tangan Pemohon</label>
                    <button type="button" id="clearSignatureBtn" class="text-xs font-semibold text-desa-700 hover:underline">Bersihkan</button>
                </div>
                <canvas id="signaturePad" width="560" height="160"
                    class="w-full h-40 rounded-xl border border-desa-line bg-white touch-none"></canvas>
                <input type="hidden" name="tanda_tangan" id="signatureInput" required>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('layanan.daftar') }}" class="civic-btn-secondary">Batal</a>
                <button type="submit" id="submitGenericBtn" class="civic-btn-primary">Kirim Permohonan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const canvas = document.getElementById('signaturePad');
        const input = document.getElementById('signatureInput');
        const clearBtn = document.getElementById('clearSignatureBtn');
        if (!canvas || !input) return;

        const ctx = canvas.getContext('2d');
        ctx.strokeStyle = '#0d2226';
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        let drawing = false;
        let hasDrawn = false;

        const getPos = (e) => {
            const r = canvas.getBoundingClientRect();
            return {
                x: (e.clientX - r.left) * (canvas.width / r.width),
                y: (e.clientY - r.top) * (canvas.height / r.height),
            };
        };

        canvas.addEventListener('pointerdown', (e) => {
            drawing = true;
            hasDrawn = true;
            const p = getPos(e);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
        });

        canvas.addEventListener('pointermove', (e) => {
            if (!drawing) return;
            const p = getPos(e);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
        });

        const stop = () => {
            if (!drawing) return;
            drawing = false;
            if (hasDrawn) input.value = canvas.toDataURL('image/png');
        };
        canvas.addEventListener('pointerup', stop);
        canvas.addEventListener('pointerleave', stop);

        clearBtn?.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            input.value = '';
            hasDrawn = false;
        });
    })();
</script>
@endpush

