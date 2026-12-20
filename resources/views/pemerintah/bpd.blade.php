@extends('pemerintah.layout')

@section('pemerintah_title', 'Badan Permusyawaratan Desa (BPD)')
@section('pemerintah_subtitle', 'Lembaga perwakilan masyarakat desa yang menjalankan fungsi legislasi, penampungan aspirasi, dan pengawasan kinerja pemerintah desa.')
@section('pemerintah_breadcrumb', 'BPD')

@section('pemerintah_content')
    @php
        $ketua = $bpdMembers->first();
        $members = $bpdMembers->skip(1)->values();
    @endphp

    @if ($bpdMembers->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-12 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200/70 text-slate-500">
                <i class="fa-solid fa-scale-balanced text-lg" aria-hidden="true"></i>
            </div>
            <h2 class="font-display text-base font-bold text-civic-navy">Data Anggota BPD Belum Tersedia</h2>
            <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                Susunan pimpinan dan anggota Badan Permusyawaratan Desa sedang dalam pemutakhiran data.
            </p>
        </div>
    @else
        <div class="space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <span class="civic-eyebrow">Fungsi Legislasi &amp; Pengawasan</span>
                    <h2 class="civic-heading mt-1 text-lg sm:text-xl">Keanggotaan BPD</h2>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-[11px] font-semibold text-slate-600">
                    <i class="fa-solid fa-people-group text-civic-amber" aria-hidden="true"></i>
                    <span>{{ $bpdMembers->count() }} Anggota Aktif</span>
                </div>
            </div>

            @if ($ketua)
                <div data-reveal="up">
                    <x-official-card
                        :official="$ketua"
                        badge="Pimpinan BPD"
                        accent="amber"
                        :featured="true"
                        fallbackTask="Memimpin rapat musyawarah desa, mengoordinasikan pembahasan rancangan peraturan desa, serta mengawasi kinerja Kepala Desa."
                    />
                </div>
            @endif

            @if ($members->isNotEmpty())
                <div>
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <h3 class="font-display text-sm sm:text-base font-bold text-civic-navy">
                            Wakil Ketua, Sekretaris &amp; Anggota BPD
                        </h3>
                        <span class="text-[11px] text-slate-500">Klik kartu untuk melihat profil dan uraian tugas</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($members as $member)
                            <div
                                data-reveal="up"
                                style="--reveal-delay: {{ min($loop->index, 7) * 50 }}ms;"
                            >
                                <x-official-card
                                    :official="$member"
                                    badge="Anggota BPD"
                                    accent="amber"
                                    fallbackTask="Menggali, menampung, dan menyalurkan aspirasi masyarakat serta mengawasi pelaksanaan kebijakan desa."
                                />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <x-official-dialog />
@endsection
