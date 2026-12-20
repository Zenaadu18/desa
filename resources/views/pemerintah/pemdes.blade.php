@extends('pemerintah.layout')

@section('pemerintah_title', 'Pemerintah Desa')
@section('pemerintah_subtitle', 'Bagan hierarki Susunan Organisasi dan Tata Kerja Pemerintah Desa Camplong II.')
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
                    <h2 class="civic-heading mt-1 text-lg sm:text-xl">Bagan Struktur Pemerintah Desa</h2>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-desa-line bg-desa-50 px-3 py-1.5 font-mono text-[11px] font-semibold text-desa-body">
                    <i class="fa-solid fa-sitemap text-desa-700" aria-hidden="true"></i>
                    <span>{{ $officials->count() }} Aparatur Aktif &middot; Klik node untuk detail</span>
                </div>
            </div>

            {{-- Bagan SOTK Modern --}}
            <div class="rounded-2xl border border-desa-line bg-desa-50/60 p-4 sm:p-6 lg:p-8">

                {{-- LEVEL 1: KEPALA DESA + GARIS KOORDINASI KE BPD --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-4">
                    <div class="hidden lg:block lg:col-span-4"></div>

                    <div class="lg:col-span-4 flex justify-center relative">
                        @if ($kades)
                            @php $kadesPayload = $makePayload($kades, 'Pimpinan Desa', 'Memimpin penyelenggaraan pemerintahan desa, pembangunan, pembinaan, dan pemberdayaan masyarakat.'); @endphp
                            <button type="button"
                                @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($kadesPayload) }})"
                                class="group relative z-10 w-full max-w-xs rounded-2xl border-2 border-desa-800 bg-desa-900 p-3 text-left text-white shadow-md transition-all hover:bg-desa-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $kades->photo }}" alt="Foto {{ $kades->name }}" width="48" height="48"
                                        class="h-12 w-12 rounded-xl border border-white/20 bg-desa-800 object-cover object-top shrink-0">
                                    <div class="min-w-0 flex-1">
                                        <span class="inline-block rounded bg-desa-400/20 px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase tracking-wider text-desa-200">
                                            {{ $kades->position }}
                                        </span>
                                        <h3 class="mt-0.5 truncate font-display text-sm font-bold text-white">
                                            {{ $kades->name }}
                                        </h3>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-desa-200/70 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true"></i>
                                </div>
                            </button>
                        @endif
                    </div>

                    {{-- Garis Koordinasi Putus-putus ke BPD --}}
                    <div class="lg:col-span-4 flex items-center justify-center lg:justify-start">
                        <div class="hidden lg:block w-10 border-t-2 border-dashed border-desa-400 -ml-4 mr-2" aria-hidden="true"></div>
                        <a href="{{ route('pemerintah.bpd') }}"
                            class="inline-flex items-center gap-2.5 rounded-xl border border-dashed border-desa-400 bg-white px-4 py-2.5 text-xs font-bold text-desa-900 shadow-2xs hover:border-desa-800 hover:bg-desa-50 transition-colors">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-desa-100 text-desa-800">
                                <i class="fa-solid fa-scale-balanced text-xs" aria-hidden="true"></i>
                            </span>
                            <span>B P D</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-desa-400" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                {{-- TENGAH: GARIS POROS KOMANDO (SOLID) + KOORDINASI (PUTUS-PUTUS) --}}
                <div class="relative py-6">
                    {{-- Garis Vertikal Poros Tengah (Desktop) --}}
                    <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 -translate-x-1/2" aria-hidden="true">
                        <div class="flex h-full items-stretch gap-1">
                            <div class="w-0.5 bg-desa-700"></div>
                            <div class="border-l-2 border-dashed border-desa-400"></div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        {{-- BARIS LEMBAGA KEMASYARAKATAN (KIRI - GARIS KOORDINASI) --}}
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-4">
                            <div class="lg:col-span-5 flex items-center justify-center lg:justify-end">
                                <a href="{{ route('lembaga.lpm') }}"
                                    class="inline-flex items-center gap-2.5 rounded-xl border border-dashed border-desa-400 bg-white px-4 py-2.5 text-xs font-bold text-desa-900 shadow-2xs hover:border-desa-800 hover:bg-desa-50 transition-colors">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-desa-100 text-desa-800">
                                        <i class="fa-solid fa-people-group text-xs" aria-hidden="true"></i>
                                    </span>
                                    <span>Lembaga Kemasyarakatan</span>
                                </a>
                                <div class="hidden lg:block w-14 border-t-2 border-dashed border-desa-400 ml-2 -mr-4" aria-hidden="true"></div>
                            </div>
                            <div class="hidden lg:block lg:col-span-7"></div>
                        </div>

                        {{-- BARIS SEKRETARIS DESA (KANAN) & KAUR (DI BAWAH SEKRETARIS) + KASIE (KIRI) --}}
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-start gap-5">
                            {{-- Kiri: Kasie Pemerintahan / Pelaksana Teknis --}}
                            <div class="lg:col-span-5 lg:pt-14">
                                @if ($kasis->isNotEmpty())
                                    <div class="relative flex items-start lg:justify-end">
                                        <div class="w-full max-w-xs space-y-2.5">
                                            <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-desa-muted lg:text-right">
                                                Pelaksana Teknis
                                            </p>
                                            @foreach ($kasis as $kasi)
                                                @php $kasiPayload = $makePayload($kasi, 'Pelaksana Teknis', 'Melaksanakan tugas pelaksana teknis pemerintahan dan pelayanan masyarakat.'); @endphp
                                                <button type="button"
                                                    @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($kasiPayload) }})"
                                                    class="group flex w-full items-center gap-3 rounded-xl border border-desa-line bg-white p-2.5 text-left shadow-2xs transition-all hover:border-desa-700 hover:shadow-sm">
                                                    <img src="{{ $kasi->photo }}" alt="Foto {{ $kasi->name }}" width="40" height="40" loading="lazy"
                                                        class="h-10 w-10 rounded-lg border border-desa-100 bg-desa-50 object-cover object-top shrink-0">
                                                    <div class="min-w-0 flex-1">
                                                        <p class="truncate font-mono text-[10px] font-bold uppercase text-desa-700">{{ $kasi->position }}</p>
                                                        <p class="truncate font-display text-xs font-bold text-desa-950">{{ $kasi->name }}</p>
                                                    </div>
                                                    <i class="fa-solid fa-chevron-right text-[10px] text-desa-400 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true"></i>
                                                </button>
                                            @endforeach
                                        </div>
                                        {{-- Garis Komando & Koordinasi ke Poros Tengah --}}
                                        <div class="hidden lg:flex flex-col gap-1 w-14 mt-9 ml-2 -mr-4 shrink-0" aria-hidden="true">
                                            <div class="h-0.5 w-full bg-desa-700"></div>
                                            <div class="w-full border-t-2 border-dashed border-desa-400"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="hidden lg:block lg:col-span-2"></div>

                            {{-- Kanan: Sekretaris Desa -> Cabang Kaur --}}
                            <div class="lg:col-span-5">
                                @if ($sekdes)
                                    @php $sekdesPayload = $makePayload($sekdes, 'Sekretariat Desa', 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, perencanaan, keuangan, dan tata usaha.'); @endphp
                                    <div class="relative flex items-center">
                                        {{-- Garis Komando & Koordinasi dari Poros Tengah --}}
                                        <div class="hidden lg:flex flex-col gap-1 w-12 mr-2 -ml-4 shrink-0" aria-hidden="true">
                                            <div class="h-0.5 w-full bg-desa-700"></div>
                                            <div class="w-full border-t-2 border-dashed border-desa-400"></div>
                                        </div>

                                        <button type="button"
                                            @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($sekdesPayload) }})"
                                            class="group w-full max-w-xs rounded-xl border-2 border-desa-700/70 bg-white p-2.5 text-left shadow-xs transition-all hover:border-desa-800 hover:shadow-sm">
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $sekdes->photo }}" alt="Foto {{ $sekdes->name }}" width="44" height="44"
                                                    class="h-11 w-11 rounded-lg border border-desa-line bg-desa-50 object-cover object-top shrink-0">
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate font-mono text-[10px] font-bold uppercase text-desa-700">{{ $sekdes->position }}</p>
                                                    <p class="truncate font-display text-xs sm:text-sm font-bold text-desa-950">{{ $sekdes->name }}</p>
                                                </div>
                                                <i class="fa-solid fa-chevron-right text-[10px] text-desa-400 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true"></i>
                                            </div>
                                        </button>
                                    </div>
                                @endif

                                {{-- Cabang Kaur di Bawah Sekretaris --}}
                                @if ($kaurs->isNotEmpty())
                                    <div class="relative mt-0 lg:pl-10">
                                        <div class="h-5 w-0.5 bg-desa-700 ml-6 lg:ml-24" aria-hidden="true"></div>
                                        <div class="relative border-l-2 border-desa-700 ml-6 lg:ml-24 pl-4 space-y-2.5">
                                            @foreach ($kaurs as $kaur)
                                                @php $kaurPayload = $makePayload($kaur, 'Unsur Sekretariat', 'Membantu Sekretaris Desa dalam urusan administrasi umum, perencanaan, dan pengelolaan keuangan desa.'); @endphp
                                                <div class="relative">
                                                    <span class="absolute -left-4 top-1/2 h-0.5 w-4 -translate-y-1/2 bg-desa-700" aria-hidden="true"></span>
                                                    <button type="button"
                                                        @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($kaurPayload) }})"
                                                        class="group flex w-full max-w-xs items-center gap-3 rounded-xl border border-desa-line bg-white p-2.5 text-left shadow-2xs transition-all hover:border-desa-700 hover:shadow-sm">
                                                        <img src="{{ $kaur->photo }}" alt="Foto {{ $kaur->name }}" width="40" height="40" loading="lazy"
                                                            class="h-10 w-10 rounded-lg border border-desa-100 bg-desa-50 object-cover object-top shrink-0">
                                                        <div class="min-w-0 flex-1">
                                                            <p class="truncate font-mono text-[10px] font-bold uppercase text-desa-700">{{ $kaur->position }}</p>
                                                            <p class="truncate font-display text-xs font-bold text-desa-950">{{ $kaur->name }}</p>
                                                        </div>
                                                        <i class="fa-solid fa-chevron-right text-[10px] text-desa-400 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LEVEL BAWAH: PELAKSANA KEWILAYAHAN (DUSUN I - VI) --}}
                @if ($kadus->isNotEmpty())
                    <div class="relative pt-1">
                        {{-- Garis Horizontal Distribusi Dusun (Desktop) --}}
                        <div class="hidden lg:block mx-8 border-t-2 border-desa-700 relative" aria-hidden="true">
                            <div class="border-t-2 border-dashed border-desa-400 mt-1"></div>
                        </div>

                        <div class="mt-3 lg:mt-0 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                            @foreach ($kadus as $dusun)
                                @php $dusunPayload = $makePayload($dusun, 'Pelaksana Kewilayahan', 'Melaksanakan pembinaan ketenteraman, pelaksanaan pembangunan, dan pelayanan warga di wilayah dusun.'); @endphp
                                <div class="relative flex flex-col items-center">
                                    {{-- Konektor Vertikal ke tiap Dusun (Desktop) --}}
                                    <div class="hidden lg:flex items-stretch gap-1 h-5" aria-hidden="true">
                                        <div class="w-0.5 bg-desa-700"></div>
                                        <div class="border-l-2 border-dashed border-desa-400"></div>
                                    </div>

                                    <button type="button"
                                        @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($dusunPayload) }})"
                                        class="group w-full rounded-xl border border-desa-line bg-white p-2.5 text-center shadow-2xs transition-all hover:border-desa-700 hover:shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
                                        <img src="{{ $dusun->photo }}" alt="Foto {{ $dusun->name }}" width="40" height="40" loading="lazy"
                                            class="mx-auto h-10 w-10 rounded-lg border border-desa-100 bg-desa-50 object-cover object-top">
                                        <p class="mt-2 truncate font-mono text-[10px] font-bold uppercase text-desa-700">
                                            {{ $dusun->position }}
                                        </p>
                                        <p class="mt-0.5 truncate font-display text-xs font-bold text-desa-950 group-hover:text-desa-800">
                                            {{ $dusun->name }}
                                        </p>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- LEGENDA GARIS KOMANDO & KOORDINASI --}}
                <div class="mt-7 pt-4 border-t border-desa-line flex flex-wrap items-center gap-6 text-xs text-desa-body">
                    <span class="font-display font-bold text-desa-950">Keterangan:</span>
                    <div class="inline-flex items-center gap-2.5">
                        <span class="inline-block w-8 h-0.5 bg-desa-700" aria-hidden="true"></span>
                        <span>Garis Komando</span>
                    </div>
                    <div class="inline-flex items-center gap-2.5">
                        <span class="inline-block w-8 border-t-2 border-dashed border-desa-400" aria-hidden="true"></span>
                        <span>Garis Koordinasi</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <x-official-dialog />
@endsection
