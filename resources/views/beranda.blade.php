@extends('layouts.app')

@section('content')
<div class="w-full bg-white">
    {{-- Band 2: Audience Pills + 5 Circular Service Icons + Slim Info Ticker --}}
    @include('section.pintasan')

    {{-- Band 3: Kenali Wilayah Camplong II (Data Submenu Profil Desa) --}}
    @include('section.profil-ringkas')

    {{-- Band 4: Berita & Galeri Terkini (Portrait Photo Cards + Date Badge) --}}
    @include('section.news')

    {{-- Band 5: Transparansi APBDesa & Statistik (2 Kolom Simetris) + BMKG Full Width di Bawah --}}
    <section id="transparansi" class="bg-desa-50 border-t border-desa-100 py-14 sm:py-16 cv-auto">
        <div class="civic-container">
            <div data-reveal="up">
                <x-section-header
                    eyebrow="Akuntabilitas & Demografi"
                    title="Transparansi Anggaran & Data Desa"
                    subtitle="Ringkasan APBDesa {{ $tahun }}, statistik penduduk, dan pembaruan cuaca serta gempa BMKG."
                />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                @include('section.anggaran')
                @include('section.stat')
                @include('section.gempa')
            </div>
        </div>
    </section>

    {{-- Band 6 (Paling Bawah): Lokasi, Petunjuk Arah & Peta Desa --}}
    <section id="map-section" class="bg-white border-t border-desa-100 py-14 sm:py-16 cv-auto">
        <div class="civic-container">
            <div data-reveal="up" class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
                <div class="max-w-2xl">
                    <p class="civic-eyebrow mb-1">Geografis Desa</p>
                    <h2 class="civic-heading">Lokasi &amp; Peta Desa Camplong II</h2>
                    <p class="mt-1.5 text-sm text-desa-muted">Titik koordinat Kantor Desa Camplong II, petunjuk arah, serta peta administrasi wilayah.</p>
                </div>
                <a href="https://www.google.com/maps/dir/?api=1&destination=-10.02238876624313,123.92368075533834"
                    target="_blank" rel="noopener noreferrer"
                    class="civic-btn-primary shrink-0 self-start sm:self-auto text-xs uppercase tracking-wide">
                    <i class="fas fa-location-arrow text-[10px]" aria-hidden="true"></i>
                    <span>Petunjuk Arah</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                {{-- Peta Wilayah Administrasi --}}
                <article data-reveal="right" style="--reveal-delay: 40ms" class="civic-card overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 bg-desa-950 text-white flex items-center justify-between gap-3">
                        <h3 class="font-display text-xs sm:text-sm font-bold flex items-center gap-2">
                            <i class="fas fa-draw-polygon text-desa-400" aria-hidden="true"></i>
                            <span>Peta Wilayah Administrasi</span>
                        </h3>
                        <span class="text-[11px] text-desa-200 font-mono tabular-nums">10&deg;0'28"S 123&deg;55'35"E</span>
                    </div>
                    <div class="p-3 bg-desa-50 flex-1">
                        <div class="w-full h-[300px] sm:h-[320px] rounded-xl overflow-hidden border border-desa-line bg-desa-100">
                            <img src="{{ asset('img/wilayah.webp') }}" width="800" height="500" loading="lazy" decoding="async"
                                alt="Peta Wilayah Administrasi Desa Camplong II"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-white border-t border-desa-100 text-xs text-desa-muted">
                        Peta Administrasi Desa Camplong II, Kec. Fatuleu
                    </div>
                </article>

                {{-- Peta Satelit Interaktif Kantor Desa --}}
                <article data-reveal="left" style="--reveal-delay: 90ms" class="civic-card overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 bg-desa-800 text-white flex items-center justify-between gap-3">
                        <h3 class="font-display text-xs sm:text-sm font-bold flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-desa-200" aria-hidden="true"></i>
                            <span>Peta Satelit Kantor Desa</span>
                        </h3>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=-10.02238876624313,123.92368075533834"
                            target="_blank" rel="noopener noreferrer"
                            class="text-xs font-semibold text-desa-200 hover:text-white hover:underline">
                            Buka Google Maps <i class="fas fa-external-link-alt text-[10px] ml-1" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="p-3 bg-desa-50 flex-1" onmousedown="event.stopPropagation();">
                        <div id="map-kantor" class="w-full h-[300px] sm:h-[320px] rounded-xl border border-desa-line bg-desa-100 z-0"></div>
                    </div>
                    <div class="px-5 py-3 bg-white border-t border-desa-100 text-xs text-desa-muted">
                        Kec. Fatuleu, Kab. Kupang, Nusa Tenggara Timur
                    </div>
                </article>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    window.addEventListener('load', () => {
        const container = document.getElementById('map-kantor');
        if (!container || typeof L === 'undefined') return;

        let mapLoaded = false;
        const loadMap = () => {
            if (mapLoaded) return;
            mapLoaded = true;

            const latLong = [-10.02238876624313, 123.92368075533834];
            const mapKantor = L.map('map-kantor', {
                center: latLong,
                zoom: 17,
                maxZoom: 21,
                scrollWheelZoom: false,
            });

            L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                maxZoom: 21,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            }).addTo(mapKantor);

            L.marker(latLong).addTo(mapKantor).bindPopup('Kantor Desa Camplong II');
            setTimeout(() => mapKantor.invalidateSize(), 300);
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    loadMap();
                    observer.disconnect();
                }
            }, { rootMargin: '150px 0px' });
            observer.observe(container);
        } else {
            loadMap();
        }
    });
</script>
@endpush
