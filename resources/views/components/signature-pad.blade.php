@props([
    'formId' => 'form-pengajuan',
    'inputName' => 'tanda_tangan',
])

<div class="pt-6 border-t border-slate-200">
    <div class="flex items-center justify-between mb-3">
        <label for="signature-pad" class="civic-label mb-0 flex items-center gap-2">
            <i class="fas fa-pen-nib text-amber-600" aria-hidden="true"></i>
            <span>Tanda Tangan Digital Pemohon <span class="text-rose-600">*</span></span>
        </label>
        <button type="button" id="clear-signature"
            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 transition-colors">
            <i class="fas fa-eraser" aria-hidden="true"></i>
            <span>Bersihkan</span>
        </button>
    </div>

    <div class="bg-slate-50 rounded-xl border border-dashed border-slate-300 p-3">
        <canvas id="signature-pad" class="w-full h-44 bg-white rounded-lg border border-slate-200 cursor-crosshair touch-none"></canvas>
    </div>

    <p id="signature-error" role="alert" class="hidden mt-2 text-xs font-medium text-rose-600">
        Silakan bubuhkan tanda tangan Anda pada kotak di atas sebelum mengirim permohonan.
    </p>
    <p class="mt-2 text-xs text-slate-500">
        Gunakan jari atau mouse di dalam kotak putih di atas.
    </p>

    <input type="hidden" name="{{ $inputName }}" id="{{ $inputName }}">
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('signature-pad');
        const form = document.getElementById(@json($formId));
        const signatureInput = document.getElementById(@json($inputName));
        const clearBtn = document.getElementById('clear-signature');
        const errorEl = document.getElementById('signature-error');

        if (!canvas || !form || !signatureInput) return;

        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: '#0b1f3a',
        });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const data = signaturePad.isEmpty() ? null : signaturePad.toData();
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            signaturePad.clear();
            if (data) signaturePad.fromData(data);
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        clearBtn?.addEventListener('click', () => {
            signaturePad.clear();
            signatureInput.value = '';
            errorEl?.classList.add('hidden');
        });

        signaturePad.addEventListener('endStroke', () => {
            signatureInput.value = signaturePad.toDataURL();
            errorEl?.classList.add('hidden');
        });

        // Fallback untuk signature_pad v4.1.7 event 'end'
        signaturePad.addEventListener('end', () => {
            signatureInput.value = signaturePad.toDataURL();
            errorEl?.classList.add('hidden');
        });

        form.addEventListener('submit', (e) => {
            if (signaturePad.isEmpty()) {
                e.preventDefault();
                errorEl?.classList.remove('hidden');
                canvas.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                signatureInput.value = signaturePad.toDataURL();
                errorEl?.classList.add('hidden');
            }
        });
    });
</script>
@endpush

