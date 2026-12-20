@extends('pemerintah.layout')

@section('pemerintah_title', 'Pemerintah Desa')
@section('pemerintah_subtitle', 'Bagan hierarki Kepala Desa, Sekretaris Desa, serta perangkat pelaksana dan kewilayahan.')
@section('pemerintah_breadcrumb', 'Pemerintah Desa')

@section('pemerintah_content')
    @php
        $kades = $officials->first(fn ($o) => str_contains(strtolower($o->position), 'kepala desa')) ?? $officials->first();
        $remaining = $officials->reject(fn ($o) => $kades && $o->id === $kades->id)->values();

        $sekdes = $remaining->first(fn ($o) => str_contains(strtolower($o->position), 'sekretaris'));
        $others = $remaining->reject(fn ($o) => $sekdes && $o->id === $sekdes->id)->values();

        $kaurs = $others->filter(fn ($o) => str_contains(strtolower($o->position), 'kaur'))->values();
        $kasis = $others->filter(fn ($o) => str_contains(strtolower($o->position), 'kasi'))->values();
        $kadus = $others->filter(fn ($o) => str_contains(strtolower($o->position), 'dusun') || str_contains(strtolower($o->position), 'kadus'))->values();
        $unclassified = $others->reject(fn ($o) => $kaurs->contains('id', $o->id) || $kasis->contains('id', $o->id) || $kadus->contains('id', $o->id))->values();

        if ($unclassified->isNotEmpty()) {
            $kasis = $kasis->concat($unclassified)->values();
        }

        $branches = collect([
            ['title' => 'Unsur Sekretariat', 'subtitle' => 'Kepala Urusan (Kaur)', 'icon' => 'fa-folder-open', 'items' => $kaurs],
            ['title' => 'Pelaksana Teknis', 'subtitle' => 'Kepala Seksi (Kasi)', 'icon' => 'fa-gears', 'items' => $kasis],
            ['title' => 'Pelaksana Kewilayahan', 'subtitle' => 'Kepala Dusun', 'icon' => 'fa-map-location-dot', 'items' => $kadus],
        ])->filter(fn ($b) => $b['items']->isNotEmpty())->values();

        $makePayload = function ($person, $badge, $fallbackTask) {
            return [
                'name' => $person->name,
                'position' => $person->position,
                'photo' => $person->photo,
                'profile' => $person->profile ?? '',
                'task_function' => $person->task_function ?: $fallbackTask,
                'badge' => $badge,
            ];
        };
    @endphp

    @if ($officials->isEmpty())
        <div class="rounded-2xl border border-dashed border-desa-line bg-desa-50 px-6 py-12 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-desa-100 text-desa-700">
                <i class="fa-solid fa-users-slash text-lg" aria-hidden="true"></i>
            </div>
            <h2 class="font-display text-base font-bold text-desa-950">Data Aparatur Belum Tersedia</h2>
            <p class="mx-auto mt-1 max-w-md text-xs text-desa-muted">
                Daftar Kepala Desa dan Perangkat Desa belum dipublikasikan atau sedang dalam pembaruan data.
            </p>
        </div>
    @else
        <div class="space-y-6">
            {{-- Header Section --}}
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-desa-line pb-4">
                <div>
                    <span class="civic-eyebrow">Susunan Organisasi &amp; Tata Kerja</span>
                    <h2 class="civic-heading mt-1 text-lg sm:text-xl">Struktur Hirarki Pemerintah Desa</h2>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-desa-line bg-desa-50 px-3 py-1.5 font-mono text-[11px] font-semibold text-desa-body">
                    <i class="fa-solid fa-sitemap text-desa-700" aria-hidden="true"></i>
                    <span>{{ $officials->count() }} Aparatur Aktif &middot; Klik node untuk tupoksi</span>
                </div>
            </div>

            {{-- Bagan Hirarki Organisasi --}}
            <div class="rounded-2xl border border-desa-line bg-desa-50/50 p-4 sm:p-6 lg:p-8">
                <div class="flex flex-col items-center">
                    {{-- LEVEL 1: KEPALA DESA --}}
                    @if ($kades)
                        @php $kadesPayload = $makePayload($kades, 'Pimpinan Desa', 'Memimpin penyelenggaraan pemerintahan desa, pembangunan, pembinaan, dan pemberdayaan masyarakat.'); @endphp
                        <button type="button"
                            @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($kadesPayload) }})"
                            class="group relative w-full max-w-sm rounded-2xl border-2 border-desa-800 bg-desa-900 p-3.5 text-left text-white shadow-md transition-all hover:bg-desa-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $kades->photo }}" alt="Foto {{ $kades->name }}" width="56" height="56"
                                    class="h-14 w-14 rounded-xl border border-white/20 bg-desa-800 object-cover object-top shrink-0">
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block rounded-md bg-desa-400/20 px-2 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-desa-200">
                                        {{ $kades->position }}
                                    </span>
                                    <h3 class="mt-1 truncate font-display text-sm sm:text-base font-bold text-white">
                                        {{ $kades->name }}
                                    </h3>
                                </div>
                                <i class="fa-solid fa-chevron-right text-xs text-desa-200/70 transition-transform group-hover:translate-x-0.5 shrink-0" aria-hidden="true"></i>
                            </div>
                        </button>
                    @endif

                    {{-- Garis Vertikal Turun ke Sekdes / Cabang --}}
                    @if ($sekdes || $branches->isNotEmpty())
                        <div class="h-6 w-0.5 bg-desa-400" aria-hidden="true"></div>
                    @endif

                    {{-- LEVEL 2: SEKRETARIS DESA --}}
                    @if ($sekdes)
                        @php $sekdesPayload = $makePayload($sekdes, 'Sekretariat Desa', 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, perencanaan, keuangan, dan tata usaha.'); @endphp
                        <button type="button"
                            @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($sekdesPayload) }})"
                            class="group relative w-full max-w-sm rounded-xl border-2 border-desa-700/70 bg-white p-3 text-left shadow-xs transition-all hover:border-desa-800 hover:shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
                            <div class="flex items-center gap-3">
                                <img src="{{ $sekdes->photo }}" alt="Foto {{ $sekdes->name }}" width="48" height="48"
                                    class="h-12 w-12 rounded-xl border border-desa-line bg-desa-50 object-cover object-top shrink-0">
                                <div class="min-w-0 flex-1">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-desa-700">
                                        {{ $sekdes->position }}
                                    </p>
                                    <h3 class="mt-0.5 truncate font-display text-sm font-bold text-desa-950 group-hover:text-desa-800">
                                        {{ $sekdes->name }}
                                    </h3>
                                </div>
                                <i class="fa-solid fa-chevron-right text-[11px] text-desa-400 transition-transform group-hover:translate-x-0.5 shrink-0" aria-hidden="true"></i>
                            </div>
                        </button>

                        @if ($branches->isNotEmpty())
                            <div class="h-6 w-0.5 bg-desa-400" aria-hidden="true"></div>
                        @endif
                    @endif

                    {{-- LEVEL 3: GARIS CABANG HORIZONTAL + UNIT PELAKSANA --}}
                    @if ($branches->isNotEmpty())
                        <div class="w-full">
                            {{-- Garis horizontal penghubung antar kolom (desktop) --}}
                            @if ($branches->count() > 1)
                                <div class="hidden lg:grid {{ $branches->count() === 2 ? 'grid-cols-2' : 'grid-cols-3' }} px-12" aria-hidden="true">
                                    @foreach ($branches as $idx => $branch)
                                        <div class="relative h-5">
                                            @if ($idx === 0)
                                                <div class="absolute top-0 right-0 left-1/2 h-0.5 bg-desa-400"></div>
                                            @elseif ($idx === $branches->count() - 1)
                                                <div class="absolute top-0 left-0 right-1/2 h-0.5 bg-desa-400"></div>
                                            @else
                                                <div class="absolute inset-x-0 top-0 h-0.5 bg-desa-400"></div>
                                            @endif
                                            <div class="mx-auto h-full w-0.5 bg-desa-400"></div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="grid grid-cols-1 {{ $branches->count() === 2 ? 'lg:grid-cols-2' : ($branches->count() >= 3 ? 'lg:grid-cols-3' : '') }} gap-5 items-start">
                                @foreach ($branches as $branch)
                                    <div class="space-y-2.5">
                                        {{-- Header Cabang --}}
                                        <div class="flex items-center gap-2.5 rounded-xl border border-desa-200 bg-desa-100/80 px-3.5 py-2.5">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-desa-800 text-white text-xs shrink-0">
                                                <i class="fa-solid {{ $branch['icon'] }}" aria-hidden="true"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-display text-xs font-bold text-desa-950 truncate">{{ $branch['title'] }}</p>
                                                <p class="text-[11px] text-desa-muted truncate">{{ $branch['subtitle'] }}</p>
                                            </div>
                                        </div>

                                        {{-- Node Anggota dengan Garis Cabang Vertikal di Kiri --}}
                                        <div class="relative ml-4 border-l-2 border-desa-300 pl-4 space-y-2 pt-1">
                                            @foreach ($branch['items'] as $person)
                                                @php $personPayload = $makePayload($person, $branch['title'], 'Melaksanakan tugas penyelenggaraan pemerintahan dan pelayanan administrasi sesuai bidang jabatan.'); @endphp
                                                <div class="relative">
                                                    <span class="absolute -left-4 top-1/2 h-0.5 w-4 -translate-y-1/2 bg-desa-300" aria-hidden="true"></span>
                                                    <button type="button"
                                                        @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($personPayload) }})"
                                                        class="group flex w-full items-center gap-3 rounded-xl border border-desa-line bg-white px-3 py-2.5 text-left transition-all hover:border-desa-700/60 hover:shadow-xs focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
                                                        <img src="{{ $person->photo }}" alt="Foto {{ $person->name }}" width="40" height="40" loading="lazy"
                                                            class="h-10 w-10 rounded-lg border border-desa-100 bg-desa-50 object-cover object-top shrink-0">
                                                        <div class="min-w-0 flex-1">
                                                            <p class="truncate font-mono text-[10px] font-bold uppercase tracking-wide text-desa-700">
                                                                {{ $person->position }}
                                                            </p>
                                                            <p class="truncate font-display text-xs sm:text-sm font-bold text-desa-950 group-hover:text-desa-800">
                                                                {{ $person->name }}
                                                            </p>
                                                        </div>
                                                        <i class="fa-solid fa-chevron-right text-[10px] text-desa-400 transition-transform group-hover:translate-x-0.5 shrink-0" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <x-official-dialog />
@endsection
