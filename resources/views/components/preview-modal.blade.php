<dialog id="civic-preview-dialog" closedby="any" aria-labelledby="preview-dialog-title" class="w-full max-w-4xl">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col h-[85dvh]">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50 shrink-0">
            <h3 id="preview-dialog-title" class="text-sm font-semibold text-slate-900 flex items-center gap-2 truncate">
                <i class="fas fa-file-alt text-blue-700" aria-hidden="true"></i>
                <span data-preview-title>Pratinjau Dokumen</span>
            </h3>
            <button type="button" data-preview-close aria-label="Tutup pratinjau"
                class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-200/70 text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition-colors">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="flex-1 bg-slate-100 p-4 sm:p-6 overflow-hidden flex items-center justify-center">
            <img data-preview-image src="" alt="Pratinjau dokumen" class="hidden max-w-full max-h-full object-contain rounded-xl">
            <iframe data-preview-frame src="about:blank" title="Pratinjau dokumen" class="hidden w-full h-full rounded-xl border border-slate-200 bg-white"></iframe>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-200 flex justify-end gap-3 bg-white shrink-0">
            <button type="button" data-preview-close class="civic-btn-secondary">
                Tutup
            </button>
            <a data-preview-download href="#" download class="civic-btn-primary">
                <i class="fas fa-download text-xs" aria-hidden="true"></i>
                <span>Unduh File</span>
            </a>
        </div>
    </div>
</dialog>
