<div
    x-data="{
        official: null,
        open(detail) {
            this.official = detail;
            this.$nextTick(() => {
                if (this.$refs.dialog && !this.$refs.dialog.open) {
                    this.$refs.dialog.showModal();
                }
            });
        },
        close() {
            if (this.$refs.dialog && this.$refs.dialog.open) {
                this.$refs.dialog.close();
            }
        },
        parsedRows() {
            if (!this.official || !this.official.profile) return [];
            return this.official.profile
                .split('\n')
                .map(line => line.trim())
                .filter(Boolean)
                .map(line => {
                    const idx = line.indexOf(':');
                    if (idx > -1) {
                        return {
                            label: line.slice(0, idx).trim(),
                            value: line.slice(idx + 1).trim(),
                            isPair: true
                        };
                    }
                    return { label: '', value: line, isPair: false };
                });
        }
    }"
    @open-official-dialog.window="open($event.detail)"
>
    <dialog
        x-ref="dialog"
        closedby="any"
        aria-labelledby="official-dialog-name"
        @close="official = null"
        @click="if ($event.target === $refs.dialog) close()"
        class="m-auto w-[min(94vw,42rem)] max-h-[90vh] overflow-hidden rounded-2xl border border-slate-200 bg-white p-0 text-slate-800 shadow-2xl"
    >
        <template x-if="official">
            <div class="flex max-h-[90vh] flex-col">
                <div class="flex items-start justify-between gap-4 border-b border-desa-100 bg-desa-900 px-5 py-4 text-white">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img
                            :src="official.photo"
                            :alt="'Foto ' + official.name"
                            width="64"
                            height="80"
                            class="h-16 w-12 shrink-0 rounded-lg border border-white/20 object-cover object-top bg-desa-800"
                        >
                        <div class="min-w-0">
                            <span
                                class="inline-block rounded-full border border-desa-400/40 bg-desa-400/20 px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-desa-200"
                                x-text="official.badge || official.position"
                            ></span>
                            <h3
                                id="official-dialog-name"
                                class="mt-1 font-display text-base sm:text-lg font-bold leading-snug text-white truncate"
                                x-text="official.name"
                            ></h3>
                            <p class="text-xs text-slate-300 truncate" x-text="official.position"></p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="close()"
                        aria-label="Tutup detail profil"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/15 bg-white/10 text-slate-200 transition-colors hover:bg-white/20 hover:text-white focus-visible:outline-2 focus-visible:outline-white"
                    >
                        <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="flex-1 space-y-5 overflow-y-auto p-5 sm:p-6">
                    <div x-show="parsedRows().length > 0">
                        <h4 class="mb-2.5 flex items-center gap-2 font-mono text-[11px] font-semibold uppercase tracking-wider text-desa-muted">
                            <i class="fa-regular fa-address-card text-desa-700" aria-hidden="true"></i>
                            Profil Singkat
                        </h4>
                        <div class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-slate-50/60">
                            <template x-for="(row, index) in parsedRows()" :key="index">
                                <div class="px-3.5 py-2 text-xs sm:text-sm">
                                    <template x-if="row.isPair">
                                        <div class="grid grid-cols-[120px_1fr] sm:grid-cols-[150px_1fr] gap-2">
                                            <span class="font-semibold text-slate-600" x-text="row.label"></span>
                                            <span class="text-slate-800" x-text="row.value"></span>
                                        </div>
                                    </template>
                                    <template x-if="!row.isPair">
                                        <p class="text-slate-700" x-text="row.value"></p>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div>
                        <h4 class="mb-2 flex items-center gap-2 font-mono text-[11px] font-semibold uppercase tracking-wider text-desa-muted">
                            <i class="fa-solid fa-list-check text-desa-700" aria-hidden="true"></i>
                            Tugas Pokok &amp; Fungsi
                        </h4>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 text-xs sm:text-sm leading-relaxed text-slate-700 whitespace-pre-line" x-text="official.task_function"></div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 bg-slate-50 px-5 py-3">
                    <button type="button" @click="close()" class="civic-btn-secondary px-4 py-2 text-xs">
                        Tutup
                    </button>
                </div>
            </div>
        </template>
    </dialog>
</div>

