@extends('layouts.app')

@section('content')
<div class="overflow-x-hidden w-full bg-gray-50">


    @include('section.info')

    @include('section.hero')

    @include('section.pintasan')

    @include('section.news')

    @include('section.anggaran')

    @include('section.stat')

    @include('section.gempa')



    <section id="map-section" class="py-12 bg-slate-50">
        <div class="container mx-auto ">
            <div class="relative mb-10">

                {{-- TITLE CENTER --}}
                <div class="text-center">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">
                        Wilayah Administrasi <span class="text-blue-600">Desa Camplong 2</span>
                    </h2>
                    <div class="w-24 h-1 bg-blue-600 mx-auto mt-2 rounded-full"></div>

                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                {{-- KARTU 1: LOKASI KANTOR (Interactive Map) --}}
                {{-- Tambahkan wire:ignore jika menggunakan Livewire --}}
                <div
                    class="bg-white rounded-[32px] shadow-xl shadow-slate-200/50 border border-white overflow-hidden group">
                    <div class="bg-gradient-to-r from-slate-800 to-slate-700 p-4 flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center text-blue-400">
                            <i class="fas fa-map-marker-alt text-sm"></i>
                        </div>
                        <h3 class="text-white font-black uppercase tracking-widest text-[11px]">Lokasi Kantor Desa</h3>
                    </div>
                    <div class="p-2" onmousedown="event.stopPropagation();">
                        {{-- Kontainer Peta Kantor --}}
                        <div id="map-kantor"
                            class="w-full h-72 rounded-[24px] z-0 border border-slate-100 shadow-inner"></div>
                    </div>
                    <div class="p-4 bg-slate-50 flex justify-between items-center">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-tight">Kec. Fatuleu, Kab.
                            Kupang</p>
                        {{-- Link Google Maps dengan Koordinat Presisi --}}
                        <a href="https://www.google.com/maps/dir/?api=1&destination=-10.02238876624313, 123.92368075533834"
                            target="_blank" rel="noopener noreferrer"
                            class="text-[10px] font-black text-blue-600 uppercase bg-blue-50 px-3 py-1.5 rounded-full hover:bg-blue-600 hover:text-white transition-all">
                            Petunjuk Arah <i class="fas fa-directions ml-1 text-[8px]"></i>
                        </a>
                    </div>
                </div>

                {{-- KARTU 2: PETA WILAYAH (Image Based) --}}
                <div
                    class="bg-white rounded-[32px] shadow-xl shadow-slate-200/50 border border-white overflow-hidden group">
                    <div class="bg-gradient-to-r from-blue-700 to-blue-600 p-4 flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center text-white">
                            <i class="fas fa-draw-polygon text-sm"></i>
                        </div>
                        <h3 class="text-white font-black uppercase tracking-widest text-[11px]">Wilayah Administrasi
                            Camplong 2</h3>
                    </div>
                    <div class="p-2">
                        {{-- Menampilkan Gambar wilayah.png --}}
                        <div class="w-full h-72 rounded-[24px] overflow-hidden border border-slate-100 relative group">
                            <img src="{{ asset('img/wilayah.webp') }}" alt="Peta Wilayah Camplong 2" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 group-hover:cursor-zoom-in">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-all"></div>
                        </div>
                    </div>
                    <div class="p-4 bg-slate-50 flex justify-between items-center">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-tight">Koordinat: 10°0'28"S
                            123°55'35"E</p>
                        <span
                            class="text-[9px] font-black text-slate-400 uppercase tracking-widest underline decoration-blue-500/30">Peta
                            Statis</span>
                    </div>
                </div>

            </div>
        </div>
    </section>




</div>
@endsection
<script>
window.addEventListener('load', () => {

    let mapLoaded = false;
    let mapKantor = null;

    const loadMap = () => {
        if (mapLoaded) return;
        mapLoaded = true;

        const latLong = [-10.02238876624313, 123.92368075533834];

        mapKantor = L.map('map-kantor', {
            center: latLong,
            zoom: 18,
            maxZoom: 21,
            scrollWheelZoom: false,
            tap: false,
        });

        L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 21,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        }).addTo(mapKantor);

        L.marker(latLong).addTo(mapKantor)
            .bindPopup('Kantor Desa Camplong 2');

        setTimeout(() => {
            mapKantor.invalidateSize();
        }, 500);

        const mapContainer = document.getElementById('map-kantor');
        mapContainer.addEventListener('click', e => e.stopPropagation());
    };

    // Delay sedikit biar hero benar-benar tampil dulu
    setTimeout(() => {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                loadMap();
            }
        });

        observer.observe(document.getElementById('map-kantor'));
    }, 1500);

});
</script>