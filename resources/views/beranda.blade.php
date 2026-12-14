@extends('layouts.app')

@section('content')
<div class="w-full bg-slate-50">
    @include('section.info')
    @include('section.hero')
    @include('section.pintasan')
    @include('section.news')
    @include('section.anggaran')
    @include('section.stat')
    @include('section.gempa')

    <section id="map-section" class="py-10 lg:py-12 cv-auto">
        <div class="civic-container">
            <x-section-header
                eyebrow="Geografis Desa"
                title="Peta & Lokasi Kantor Desa"
                subtitle="Titik lokasi Kantor Desa Camplong II serta batas wilayah administrasi."
                :actionHref="route('profil.geografis')"
                actionLabel="Profil Geografis"
            />

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Peta Interaktif Kantor --}}
                <div class="civic-card overflow-hidden">
                    <div class="px-5 py-3.5 bg-civic-navy text-white flex items-center justify-between">
                        <h3 class="text-xs font-bold flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-amber-400" aria-hidden="true"></i>
                            <span>Lokasi Kantor Desa</span>
                        </h3>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=-10.02238876624313,123.92368075533834"
                            target="_blank" rel="noopener noreferrer"
                            class="text-xs font-semibold text-amber-400 hover:underline">
                            Petunjuk Arah <i class="fas fa-external-link-alt text-[10px] ml-1" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="p-3" onmousedown="event.stopPropagation();">
                        <div id="map-kantor" class="w-full h-72 rounded-xl border border-slate-200 z-0"></div>
                    </div>
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-600">
                        Kec. Fatuleu, Kab. Kupang, Nusa Tenggara Timur
                    </div>
                </div>

                {{-- Peta Wilayah Administrasi --}}
                <div class="civic-card overflow-hidden">
                    <div class="px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between">
                        <h3 class="text-xs font-bold flex items-center gap-2">
                            <i class="fas fa-draw-polygon text-blue-400" aria-hidden="true"></i>
                            <span>Peta Wilayah Administrasi</span>
                        </h3>
                        <span class="text-[11px] text-slate-300 tabular-nums">10°0'28"S 123°55'35"E</span>
                    </div>
                    <div class="p-3">
                        <div class="w-full h-72 rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                            <img src="{{ asset('img/wilayah.webp') }}" width="800" height="500" loading="lazy" decoding="async"
                                alt="Peta Wilayah Administrasi Desa Camplong II"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-600">
                        Peta Administrasi Desa Camplong II
                    </div>
                </div>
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

        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                loadMap();
                observer.disconnect();
            }
        });
        observer.observe(container);
    });
</script>
@endpush
