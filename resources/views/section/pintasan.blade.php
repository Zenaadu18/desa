<section class="bg-white pt-4 pb-10 sm:pb-12">
    <div class="civic-container">
        <div data-reveal="up" class="flex flex-col lg:flex-row lg:items-center justify-between gap-7">
            {{-- 2 Stacked Audience Pill Buttons --}}
            <div class="flex flex-row lg:flex-col gap-2.5 lg:min-w-[185px]">
                <a href="{{ auth()->check() ? route('pengajuan.index') : route('layanan.daftar') }}"
                    class="flex-1 lg:flex-none min-h-[44px] inline-flex items-center justify-center rounded-full bg-desa-800 px-5 py-2.5 font-display text-xs font-bold uppercase tracking-wide text-white hover:bg-desa-900 transition-colors">
                    Layanan Warga
                </a>
                <a href="{{ route('layanan.lapor') }}"
                    class="flex-1 lg:flex-none min-h-[44px] inline-flex items-center justify-center rounded-full bg-desa-400 px-5 py-2.5 font-display text-xs font-bold uppercase tracking-wide text-desa-950 hover:bg-desa-200 transition-colors">
                    Lapor &amp; Aduan
                </a>
            </div>

            {{-- 5 Circular Teal Icon Buttons --}}
            @php
                $circleItems = [
                    ['route' => 'pemdes', 'icon' => 'fa-landmark', 'label' => 'Pemdes & BPD'],
                    ['route' => 'layanan.daftar', 'icon' => 'fa-file-signature', 'label' => 'Surat Online'],
                    ['route' => 'lembaga.bumdes', 'icon' => 'fa-store', 'label' => 'BUMDes'],
                    ['route' => 'lembaga.lpm', 'icon' => 'fa-people-group', 'label' => 'Lembaga Desa'],
                    ['route' => 'statistik.kependudukan', 'icon' => 'fa-chart-column', 'label' => 'Statistik'],
                ];
            @endphp

            <div class="flex-1 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                @foreach($circleItems as $item)
                    <a href="{{ route($item['route']) }}"
                        class="group flex flex-col items-center text-center gap-2.5 py-1.5 rounded-xl focus-visible:outline-2 focus-visible:outline-desa-700">
                        <span class="desa-circle-disc w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-full bg-desa-800 text-white flex items-center justify-center shadow-md group-hover:bg-desa-700 transition-colors">
                            <i class="fas {{ $item['icon'] }} text-xl sm:text-2xl" aria-hidden="true"></i>
                        </span>
                        <span class="font-display text-[11px] font-bold uppercase tracking-wide text-desa-950 group-hover:text-desa-700 transition-colors">
                            {{ $item['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Slim Announcement Ticker --}}
        @include('section.info')
    </div>
</section>
