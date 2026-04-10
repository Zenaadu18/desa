{{-- Hero Header: Optimized Typography & Balanced Proportion --}}
<section
    class="relative w-full min-h-[600px] lg:min-h-[750px] overflow-hidden border-b border-blue-400/20 bg-blue-950 flex items-center">

    {{-- Background Tetap Sama --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('img/cover/gunung.webp') }}" class="w-full h-full object-cover brightness-[0.3] scale-105" />
        {{-- Overlay Grid untuk kesan Futuristik --}}
        <div
            class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-blue-950/20 via-transparent to-blue-950"></div>
    </div>

    {{-- Animasi Blur Tetap Sama --}}
    <div class="absolute inset-0 z-10 pointer-events-none opacity-30">
        <div class="absolute w-96 h-96 bg-blue-500/20 rounded-full blur-[120px] animate-bounce-all-1"></div>
        <div class="absolute w-72 h-72 bg-orange-400/10 rounded-full blur-[100px] animate-bounce-all-2"></div>
    </div>

    <div class="relative z-20 container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12">

            {{-- KIRI: Identitas --}}
            <div class="flex flex-col md:flex-row items-center gap-6 group">
                <div class="relative">
                    <div class="absolute inset-0 bg-white/20 blur-2xl rounded-full scale-150 animate-pulse"></div>
                    <img src="{{ asset('img/logo/logo.png') }}"
                        class="relative h-20 md:h-28 w-auto object-contain animate-flip-y">
                </div>

                <div class="flex flex-col text-center md:text-left">
                    <span
                        class="text-orange-400 font-black text-[10px] md:text-xs uppercase tracking-[0.5em] mb-2 block">Pemerintah
                        Kabupaten Kupang</span>
                    <h1
                        class="text-3xl md:text-6xl font-black text-white tracking-tighter uppercase italic leading-none">
                        Desa <span class="text-orange-400 drop-shadow-[0_0_15px_rgba(251,146,60,0.5)]">Camplong
                            II</span>
                    </h1>
                    <p class="text-sm md:text-lg text-blue-200/80 font-medium tracking-[0.1em] mt-3 uppercase">
                        Kecamatan Fatuleu • <span class="text-white">Nusa Tenggara Timur</span>
                    </p>
                </div>
            </div>

            {{-- KANAN: Jam & Cuaca/Info --}}
            <div class="flex flex-col items-center lg:items-end text-center lg:text-right">
                <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-[2.5rem] shadow-2xl">
                    <span id="realtime-date"
                        class="text-sm md:text-lg font-bold tracking-[0.2em] text-blue-100 uppercase block mb-1">
                        Memuat Tanggal...
                    </span>
                    <h2 id="realtime-clock"
                        class="text-6xl md:text-8xl font-black text-orange-400 tabular-nums leading-none tracking-tighter">
                        00:00
                    </h2>
                    <div
                        class="flex items-center justify-center lg:justify-end gap-3 mt-4 text-[10px] font-black text-white/50 uppercase tracking-widest">
                        <span class="flex items-center gap-1"><i class="fas fa-map-marker-alt text-orange-400"></i>
                            Zone: WITA</span>
                        <span class="w-1 h-1 bg-white/20 rounded-full"></span>
                        <span class="flex items-center gap-1"><i class="fas fa-thermometer-half text-orange-400"></i>
                            Est. 28°C</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAWAH (TENGAH): Quick Stats / Info Cards (MENGISI KEKOSONGAN) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-20 max-w-5xl mx-auto">
            @php
            // Kartu pertama mengambil data dinamis $totalPenduduk dari database
            // Sisanya adalah informasi statis untuk pelayanan desa
            $stats = [
            [
            'icon' => 'fa-users',
            'label' => 'Total Penduduk',
            'value' => number_format($totalPenduduk, 0, ',', '.')
            ],
            [
            'icon' => 'fa-file-invoice',
            'label' => 'Layanan Online',
            'value' => '24 Jam'
            ],
            [
            'icon' => 'fa-shield-alt',
            'label' => 'Keamanan',
            'value' => 'Terjamin'
            ],
            [
            'icon' => 'fa-leaf',
            'label' => 'Potensi Desa',
            'value' => 'Pertanian'
            ],
            ];
            @endphp

            @foreach($stats as $s)
            <div
                class="group p-4 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-orange-500/20 hover:border-orange-500/50 transition-all duration-500 cursor-pointer shadow-xl">
                <div class="flex items-center gap-4">
                    {{-- Icon Container --}}
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center text-orange-400 group-hover:scale-110 group-hover:bg-orange-500 group-hover:text-white transition-all duration-500">
                        <i class="fas {{ $s['icon'] }}"></i>
                    </div>

                    {{-- Text Container --}}
                    <div>
                        <p class="text-[9px] font-black text-blue-300 uppercase tracking-widest leading-none mb-1">
                            {{ $s['label'] }}
                        </p>
                        <p class="text-sm font-bold text-white uppercase tracking-tight">
                            {{ $s['value'] }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-50">
        <span class="text-[8px] font-black text-white uppercase tracking-[0.4em]">Scroll</span>
        <div class="w-0.5 h-12 bg-gradient-to-b from-orange-500 to-transparent"></div>
    </div>
</section>

<style>
    /* Animasi Flip Muka-Belakang */
    @keyframes flip-y {
        0% {
            transform: rotateY(0deg);
        }

        100% {
            transform: rotateY(-360deg);
        }
    }

    .animate-flip-y {
        animation: flip-y 12s linear infinite;
        color: aliceblue;
    }

    /* Physics-based Bounce Animations (Background) */
    @keyframes bounce-all-1 {

        0%,
        100% {
            transform: translate(0, 0);
        }

        25% {
            transform: translate(60vw, 15vh);
        }

        50% {
            transform: translate(25vw, 40vh);
        }

        75% {
            transform: translate(-5vw, 15vh);
        }
    }

    @keyframes bounce-all-2 {

        0%,
        100% {
            transform: translate(75vw, 40vh);
        }

        30% {
            transform: translate(10vw, 10vh);
        }

        60% {
            transform: translate(35vw, 25vh);
        }
    }

    .animate-bounce-all-1 {
        animation: bounce-all-1 35s linear infinite;
    }

    .animate-bounce-all-2 {
        animation: bounce-all-2 40s linear infinite;
    }
</style>

<script>
    function updateClock() {
        const now = new Date();
        
        // Format Tanggal Indonesia
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        document.getElementById('realtime-date').textContent = now.toLocaleDateString('id-ID', options);

        // Format Jam:Menit (H:M)
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('realtime-clock').textContent = `${hours}:${minutes}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>