@extends('pemerintah.layout')

@section('pemerintah_title', 'Pemerintah Desa')
@section('pemerintah_subtitle', 'Direktori Kepala Desa dan Perangkat Desa yang menyelenggarakan pemerintahan dan pelayanan publik.')
@section('pemerintah_breadcrumb', 'Pemerintah Desa')

@section('pemerintah_content')
    @php
        $leader = $officials->first();
        $staff = $officials->skip(1)->values();
    @endphp

    @if ($officials->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-12 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200/70 text-slate-500">
                <i class="fa-solid fa-users-slash text-lg" aria-hidden="true"></i>
            </div>
            <h2 class="font-display text-base font-bold text-civic-navy">Data Aparatur Belum Tersedia</h2>
            <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                Daftar Kepala Desa dan Perangkat Desa belum dipublikasikan atau sedang dalam pembaruan data.
            </p>
        </div>
    @else
        <div class="space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <span class="civic-eyebrow">Pimpinan &amp; Pelaksana</span>
                    <h2 class="civic-heading mt-1 text-lg sm:text-xl">Aparatur Pemerintah Desa</h2>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-[11px] font-semibold text-slate-600">
                    <i class="fa-solid fa-users text-civic-blue" aria-hidden="true"></i>
                    <span>{{ $officials->count() }} Aparatur Aktif</span>
                </div>
            </div>

            @if ($leader)
                <div data-reveal="up">
                    <x-official-card
                        :official="$leader"
                        badge="Pimpinan Desa"
                        :featured="true"
                        fallbackTask="Memimpin penyelenggaraan pemerintahan desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, dan pemberdayaan masyarakat."
                    />
                </div>
            @endif

            @if ($staff->isNotEmpty())
                <div>
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <h3 class="font-display text-sm sm:text-base font-bold text-civic-navy">
                            Perangkat Desa &amp; Pelaksana Teknis
                        </h3>
                        <span class="text-[11px] text-slate-500">Klik kartu untuk melihat biodata dan tupoksi</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($staff as $person)
                            <div
                                data-reveal="up"
                                style="--reveal-delay: {{ min($loop->index, 7) * 50 }}ms;"
                            >
                                <x-official-card
                                    :official="$person"
                                    badge="Perangkat"
                                    fallbackTask="Melaksanakan tugas penyelenggaraan pemerintahan dan pelayanan administrasi sesuai bidang jabatan."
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
