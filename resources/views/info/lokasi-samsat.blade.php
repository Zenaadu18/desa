@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                    Titik Lokasi <span class="text-orange-500 italic">Samsat NTT</span>
                </h1>
                <div class="flex items-center gap-3 mt-4">
                    <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                    <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                    <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Sebaran Layanan Publik</span>
                </div>
            </div>

            {{-- MODERN FILTER PANEL --}}
            <div class="flex flex-wrap items-center gap-3 bg-white/60 backdrop-blur-md p-3 rounded-[2rem] border border-white shadow-xl shadow-slate-200/50">
                <div class="relative">
                    <i class="fas fa-filter absolute left-5 top-1/2 -translate-y-1/2 text-blue-900/30 text-xs"></i>
                    <select id="filter-jenis" 
                        class="bg-white border-none shadow-sm rounded-2xl pl-10 pr-10 py-3 text-[11px] font-black uppercase tracking-wider text-slate-700 focus:ring-2 focus:ring-blue-900 appearance-none cursor-pointer hover:bg-slate-50 transition-all min-w-[200px]">
                        <option value="">Semua Jenis Samsat</option>
                        <option value="Samsat Induk">Samsat Induk</option>
                        <option value="Samsat Corner">Samsat Corner</option>
                        <option value="Samsat Keliling">Samsat Keliling</option>
                    </select>
                </div>

                <div class="relative">
                    <i class="fas fa-map-location-dot absolute left-5 top-1/2 -translate-y-1/2 text-blue-900/30 text-xs"></i>
                    <select id="filter-wilayah" 
                        class="bg-white border-none shadow-sm rounded-2xl pl-10 pr-10 py-3 text-[11px] font-black uppercase tracking-wider text-slate-700 focus:ring-2 focus:ring-blue-900 appearance-none cursor-pointer hover:bg-slate-50 transition-all min-w-[200px]">
                        <option value="">Semua Wilayah</option>
                        @foreach($daftar_wilayah as $wilayah)
                            <option value="{{ $wilayah }}">{{ $wilayah }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- MAP CONTAINER --}}
        <div class="relative group">
            {{-- Decorative Elements --}}
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-orange-500/10 rounded-full blur-3xl group-hover:bg-orange-500/20 transition-all"></div>
            <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-blue-900/10 rounded-full blur-3xl group-hover:bg-blue-900/20 transition-all"></div>

            <div class="bg-white p-3 rounded-[3.5rem] shadow-2xl shadow-slate-300/50 border border-white relative z-10">
                <div id="map" class="w-full h-[650px] rounded-[3rem] z-0 overflow-hidden"></div>
            </div>
            
            {{-- LEGEND FLOATING BOX --}}
            <div class="absolute bottom-10 left-10 z-[1000] bg-white/90 backdrop-blur-md p-6 rounded-[2rem] border border-white shadow-2xl hidden md:block border-l-8 border-l-blue-900">
                <h4 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4 italic">Keterangan Ikon</h4>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-900 text-white rounded-xl flex items-center justify-center text-[10px] shadow-lg shadow-blue-900/20"><i class="fas fa-university"></i></div>
                        <span class="text-[10px] font-black uppercase text-slate-700 tracking-tighter">Samsat Induk</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-orange-500 text-white rounded-xl flex items-center justify-center text-[10px] shadow-lg shadow-orange-500/20"><i class="fas fa-store"></i></div>
                        <span class="text-[10px] font-black uppercase text-slate-700 tracking-tighter">Samsat Corner</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-emerald-500 text-white rounded-xl flex items-center justify-center text-[10px] shadow-lg shadow-emerald-500/20"><i class="fas fa-car"></i></div>
                        <span class="text-[10px] font-black uppercase text-slate-700 tracking-tighter">Samsat Keliling</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling khusus Leaflet Popup agar sesuai tema */
    .leaflet-popup-content-wrapper {
        border-radius: 1.5rem !important;
        padding: 8px !important;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1) !important;
    }
    .leaflet-popup-tip {
        background: white !important;
    }
    /* Mencegah icon Tailwind berantakan di dalam Leaflet */
    .custom-div-icon {
        background: none !important;
        border: none !important;
    }
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('map', {
        zoomControl: false // Kita pindahkan kontrol zoom agar lebih rapi
    }).setView([-9.5, 122.5], 7);

    // Tambah zoom control di pojok kanan bawah
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; CartoDB'
    }).addTo(map);

    var locations = @json($titik_samsat);
    var markers = [];

    function renderMarkers(filteredData) {
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        filteredData.forEach(function(loc) {
            let iconColor = 'bg-blue-900';
            let iconSymbol = 'fa-university';
            
            if(loc.jenis === 'Samsat Corner') {
                iconColor = 'bg-orange-500';
                iconSymbol = 'fa-store';
            } else if(loc.jenis === 'Samsat Keliling') {
                iconColor = 'bg-emerald-500';
                iconSymbol = 'fa-car';
            }

            var customIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `
                    <div class="relative flex items-center justify-center w-12 h-12">
                        <div class="absolute inline-flex w-full h-full rounded-full ${iconColor} opacity-20 animate-ping"></div>
                        <div class="relative flex items-center justify-center w-9 h-9 ${iconColor} rounded-2xl border-2 border-white shadow-xl text-white transform -rotate-3 hover:rotate-0 transition-transform duration-300">
                            <i class="fas ${iconSymbol} text-xs"></i>
                        </div>
                        <div class="absolute -bottom-1 w-2 h-2 ${iconColor} rotate-45 border-r border-b border-white"></div>
                    </div>
                `,
                iconSize: [48, 48],
                iconAnchor: [24, 48],
                popupAnchor: [0, -45]
            });

            var marker = L.marker([loc.lat, loc.lng], { icon: customIcon })
                .addTo(map)
                .bindPopup(`
                    <div class="p-2">
                        <span class="inline-block px-2 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest ${iconColor} text-white mb-2 italic">
                            ${loc.jenis}
                        </span>
                        <h4 class="text-slate-900 font-black text-sm leading-tight mb-1 uppercase tracking-tighter">${loc.nama}</h4>
                        <div class="flex items-start gap-2 text-slate-400 mt-2">
                            <i class="fas fa-location-dot text-[10px] mt-1"></i>
                            <p class="text-[10px] font-bold uppercase leading-relaxed tracking-tighter">
                                ${loc.nama === 'Samsat Corner Stadion Oepoi' ? 'Stadion Oepoi, Kota Kupang' : loc.wilayah}
                            </p>
                        </div>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${loc.lat},${loc.lng}" target="_blank" 
                           class="mt-4 flex items-center justify-center gap-2 w-full bg-slate-900 text-white py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-orange-500 transition-colors">
                            <i class="fas fa-directions"></i> Petunjuk Arah
                        </a>
                    </div>
                `);
            
            markers.push(marker);
        });
        
        if (filteredData.length > 0 && filteredData.length < locations.length) {
            var group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.3));
        }
    }

    renderMarkers(locations);

    document.querySelectorAll('select').forEach(select => {
        select.addEventListener('change', function() {
            var jenis = document.getElementById('filter-jenis').value;
            var wilayah = document.getElementById('filter-wilayah').value;

            var filtered = locations.filter(loc => {
                return (jenis === "" || loc.jenis === jenis) && 
                       (wilayah === "" || loc.wilayah === wilayah);
            });

            renderMarkers(filtered);
        });
    });
</script>
@endsection