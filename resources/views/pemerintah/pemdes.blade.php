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

        $officialsMap = $officials->mapWithKeys(function ($person) use ($kades, $sekdes) {
            $badge = 'Perangkat Desa';
            $fallbackTask = 'Melaksanakan tugas pokok dan fungsi pelayanan pemerintahan dan administrasi desa sesuai bidang jabatan.';

            if ($kades && $person->id === $kades->id) {
                $badge = 'Pimpinan Desa';
                $fallbackTask = 'Memimpin penyelenggaraan pemerintahan desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, dan pemberdayaan masyarakat.';
            } elseif ($sekdes && $person->id === $sekdes->id) {
                $badge = 'Sekretariat Desa';
                $fallbackTask = 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, perencanaan, keuangan, dan tata usaha.';
            } elseif (str_contains(strtolower($person->position), 'kaur')) {
                $badge = 'Unsur Sekretariat';
            } elseif (str_contains(strtolower($person->position), 'kasi')) {
                $badge = 'Pelaksana Teknis';
            } elseif (str_contains(strtolower($person->position), 'dusun') || str_contains(strtolower($person->position), 'kadus')) {
                $badge = 'Pelaksana Kewilayahan';
                $fallbackTask = 'Melaksanakan pembinaan ketenteraman, pelaksanaan pembangunan, dan pelayanan warga di wilayah dusun.';
            }

            return [
                $person->id => [
                    'name' => $person->name,
                    'position' => $person->position,
                    'photo' => $person->photo,
                    'profile' => $person->profile ?? '',
                    'task_function' => $person->task_function ?: $fallbackTask,
                    'badge' => $badge,
                ],
            ];
        });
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
        <div class="space-y-6"
            x-data="{
                officials: {{ \Illuminate\Support\Js::from($officialsMap) }},
                openOfficial(id) {
                    const item = this.officials[id];
                    if (item) {
                        window.dispatchEvent(new CustomEvent('open-official-dialog', { detail: item }));
                    }
                }
            }">

            {{-- Header Section --}}
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-desa-line pb-4">
                <div>
                    <span class="civic-eyebrow">Susunan Organisasi &amp; Tata Kerja</span>
                    <h2 class="civic-heading mt-1 text-lg sm:text-xl">Bagan Struktur Pemerintah Desa</h2>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-desa-line bg-desa-50 px-3 py-1.5 font-mono text-[11px] font-semibold text-desa-body">
                    <i class="fa-solid fa-sitemap text-desa-700" aria-hidden="true"></i>
                    <span>{{ $officials->count() }} Aparatur Aktif &middot; Klik foto/nama untuk detail</span>
                </div>
            </div>

            {{-- Bagan SOTK Modern --}}
            <div class="rounded-2xl border border-desa-line bg-desa-50/60 p-4 sm:p-6 lg:p-8">

                {{-- LEVEL 1: KEPALA DESA + GARIS KOORDINASI KE BPD --}}
                <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_1fr] items-center gap-3 lg:gap-0">
                    <div class="hidden lg:block"></div>

                    {{-- Kepala Desa (Tengah) --}}
                    <div class="flex justify-center">
                        @if ($kades)
                            <button type="button"
                                @click="openOfficial({{ $kades->id }})"
                                class="group relative z-10 w-full max-w-xs cursor-pointer rounded-2xl border-2 border-desa-800 bg-desa-900 p-3 text-left text-white shadow-md transition-all hover:bg-desa-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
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

                    {{-- Garis Koordinasi Putus-putus ke BPD (tersambung langsung ke sisi kanan card Kades) --}}
                    <div class="flex items-center justify-center lg:justify-start">
                        <div class="hidden lg:block w-10 border-t-2 border-dashed border-desa-400 shrink-0" aria-hidden="true"></div>
                        <a href="{{ route('bpd') }}"
                            class="relative z-10 inline-flex items-center gap-2.5 rounded-xl border border-dashed border-desa-400 bg-white px-4 py-2.5 text-xs font-bold text-desa-900 shadow-2xs hover:border-desa-800 hover:bg-desa-50 transition-colors">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-desa-100 text-desa-800">
                                <i class="fa-solid fa-scale-balanced text-xs" aria-hidden="true"></i>
                            </span>
                            <span>B P D</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-desa-400" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                {{-- POROS TENGAH: GARIS KOMANDO UTAMA (SOLID) + KOORDINASI (PUTUS-PUTUS) DARI KEPALA DESA --}}
                <div class="relative py-6">
                    {{-- Poros Vertikal Tepat di Tengah (50%) --}}
                    <div class="hidden lg:flex pointer-events-none absolute left-1/2 top-0 bottom-0 -translate-x-1/2 items-stretch gap-1" aria-hidden="true">
                        <div class="w-0.5 bg-desa-700"></div>
                        <div class="border-l-2 border-dashed border-desa-400"></div>
                    </div>

                    <div class="space-y-6">
                        {{-- BARIS 1: LEMBAGA KEMASYARAKATAN (KIRI - GARIS KOORDINASI TERSAMBUNG KE POROS) --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
                            <div class="flex items-center justify-center lg:justify-end">
                                <a href="{{ route('lembaga.lpm') }}"
                                    class="relative z-10 inline-flex items-center gap-2.5 rounded-xl border border-dashed border-desa-400 bg-white px-4 py-2.5 text-xs font-bold text-desa-900 shadow-2xs hover:border-desa-800 hover:bg-desa-50 transition-colors">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-desa-100 text-desa-800">
                                        <i class="fa-solid fa-people-group text-xs" aria-hidden="true"></i>
                                    </span>
                                    <span>Lembaga Kemasyarakatan</span>
                                </a>
                                <div class="hidden lg:block w-16 border-t-2 border-dashed border-desa-400 shrink-0" aria-hidden="true"></div>
                            </div>
                            <div class="hidden lg:block"></div>
                        </div>

                        {{-- BARIS 2: KASIE PEMERINTAHAN (KIRI) & SEKRETARIS + KAUR (KANAN) --}}
                        <div class="grid grid-cols-1 lg:grid-cols-2 items-start gap-5 lg:gap-0">
                            {{-- KIRI: Kasie Pemerintahan terhubung ke poros tengah --}}
                            <div class="lg:pt-12">
                                @if ($kasis->isNotEmpty())
                                    <div class="flex items-start justify-center lg:justify-end">
                                        <div class="w-full max-w-xs space-y-2.5">
                                            <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-desa-muted lg:text-right">
                                                Pelaksana Teknis
                                            </p>
                                            @foreach ($kasis as $kasi)
                                                <button type="button"
                                                    @click="openOfficial({{ $kasi->id }})"
                                                    class="group relative z-10 flex w-full cursor-pointer items-center gap-3 rounded-xl border border-desa-line bg-white p-2.5 text-left shadow-2xs transition-all hover:border-desa-700 hover:shadow-sm">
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
                                        {{-- Garis komando + koordinasi menyambung tepat ke poros 50% --}}
                                        <div class="hidden lg:flex flex-col gap-1 w-14 mt-9 shrink-0" aria-hidden="true">
                                            <div class="h-0.5 w-full bg-desa-700"></div>
                                            <div class="w-full border-t-2 border-dashed border-desa-400"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- KANAN: Sekretaris Desa terhubung ke poros tengah -> Cabang Kaur --}}
                            <div>
                                @if ($sekdes)
                                    <div class="flex items-center justify-center lg:justify-start">
                                        {{-- Garis komando + koordinasi menyambung tepat dari poros 50% --}}
                                        <div class="hidden lg:flex flex-col gap-1 w-14 shrink-0" aria-hidden="true">
                                            <div class="h-0.5 w-full bg-desa-700"></div>
                                            <div class="w-full border-t-2 border-dashed border-desa-400"></div>
                                        </div>

                                        <button type="button"
                                            @click="openOfficial({{ $sekdes->id }})"
                                            class="group relative z-10 w-full max-w-xs cursor-pointer rounded-xl border-2 border-desa-700/70 bg-white p-2.5 text-left shadow-xs transition-all hover:border-desa-800 hover:shadow-sm">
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
                                    <div class="relative lg:pl-14">
                                        <div class="h-5 w-0.5 bg-desa-700 ml-8 lg:ml-24" aria-hidden="true"></div>
                                        <div class="relative border-l-2 border-desa-700 ml-8 lg:ml-24 pl-4 space-y-2.5">
                                            @foreach ($kaurs as $kaur)
                                                <div class="relative">
                                                    <span class="absolute -left-4 top-1/2 h-0.5 w-4 -translate-y-1/2 bg-desa-700" aria-hidden="true"></span>
                                                    <button type="button"
                                                        @click="openOfficial({{ $kaur->id }})"
                                                        class="group relative z-10 flex w-full max-w-xs cursor-pointer items-center gap-3 rounded-xl border border-desa-line bg-white p-2.5 text-left shadow-2xs transition-all hover:border-desa-700 hover:shadow-sm">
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

                {{-- LEVEL BAWAH: PELAKSANA KEWILAYAHAN (DUSUN I - VI) TERSAMBUNG KE POROS TENGAH --}}
                @if ($kadus->isNotEmpty())
                    <div class="relative">
                        {{-- Garis Horizontal Distribusi Dusun (Desktop) tepat menyambung dari kolom 1 ke kolom terakhir --}}
                        <div class="hidden lg:grid grid-cols-6 gap-3" aria-hidden="true">
                            @foreach ($kadus as $idx => $dusun)
                                <div class="relative h-6">
                                    @if ($idx === 0)
                                        <div class="absolute top-0 right-0 left-1/2 h-0.5 bg-desa-700"></div>
                                        <div class="absolute top-1 right-0 left-1/2 border-t-2 border-dashed border-desa-400"></div>
                                    @elseif ($idx === $kadus->count() - 1)
                                        <div class="absolute top-0 left-0 right-1/2 h-0.5 bg-desa-700"></div>
                                        <div class="absolute top-1 left-0 right-1/2 border-t-2 border-dashed border-desa-400"></div>
                                    @else
                                        <div class="absolute inset-x-0 top-0 h-0.5 bg-desa-700"></div>
                                        <div class="absolute inset-x-0 top-1 border-t-2 border-dashed border-desa-400"></div>
                                    @endif
                                    <div class="mx-auto flex h-full w-fit items-stretch gap-1">
                                        <div class="w-0.5 bg-desa-700"></div>
                                        <div class="border-l-2 border-dashed border-desa-400"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                            @foreach ($kadus as $dusun)
                                <button type="button"
                                    @click="openOfficial({{ $dusun->id }})"
                                    class="group relative z-10 w-full cursor-pointer rounded-xl border border-desa-line bg-white p-2.5 text-center shadow-2xs transition-all hover:border-desa-700 hover:shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700">
                                    <img src="{{ $dusun->photo }}" alt="Foto {{ $dusun->name }}" width="40" height="40" loading="lazy"
                                        class="mx-auto h-10 w-10 rounded-lg border border-desa-100 bg-desa-50 object-cover object-top">
                                    <p class="mt-2 truncate font-mono text-[10px] font-bold uppercase text-desa-700">
                                        {{ $dusun->position }}
                                    </p>
                                    <p class="mt-0.5 truncate font-display text-xs font-bold text-desa-950 group-hover:text-desa-800">
                                        {{ $dusun->name }}
                                    </p>
                                </button>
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
