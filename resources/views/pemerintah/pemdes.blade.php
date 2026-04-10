@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
{{-- x-data Alpine.js membungkus seluruh konten --}}
<div x-data="{ 
        openModal: false, 
        selectedUser: { name: '', pos: '', photo: '', profile: '', task: '' } 
    }" class="animate-slide-in max-w-6xl mx-auto pb-20 relative px-4 bg-slate-50">

    {{-- HEADER SECTION --}}
    <div class="mb-12 mt-8 text-center" data-aos="fade-up">
        <div class="flex justify-center items-center gap-3 mb-4">
            <div class="w-10 h-1 bg-blue-900 rounded-full"></div>
            <i class="fas fa-users text-orange-500 text-2xl"></i>
            <div class="w-10 h-1 bg-blue-900 rounded-full"></div>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-blue-900 uppercase tracking-tighter">
            Pemerintah <span class="text-orange-500">Desa Camplong II</span>
        </h2>
    </div>

    {{-- 1. KEPALA DESA (Statis di Atas) --}}
    <div class="mb-20 flex justify-center" data-aos="fade-up">
        @if($officials->count() > 0)
            @php $kades = $officials->first(); @endphp
            <div @click="
                    openModal = true; 
                    selectedUser = { 
                        name: {{ json_encode($kades->name) }}, 
                        pos: {{ json_encode($kades->position) }}, 
                        photo: '{{ $kades->photo }}', 
                        profile: {{ json_encode($kades->profile) }},
                        task: {{ json_encode($kades->task_function ?? 'Memimpin penyelenggaraan pemerintahan desa.') }}
                    }
                 "
                class="group relative bg-white p-8 rounded-[3rem] shadow-2xl border-2 border-orange-100 text-center cursor-pointer transform hover:-translate-y-2 transition-all duration-300 max-w-sm w-full">
                
                {{-- Badge Khusus Pimpinan --}}
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-orange-500 text-white px-6 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-lg z-10">
                    Pimpinan Tertinggi
                </div>

                <div class="w-48 h-48 mx-auto bg-slate-100 rounded-[2.5rem] mb-6 overflow-hidden border-4 border-white shadow-xl group-hover:border-orange-200 transition-colors">
                    <img src="{{ $kades->photo }}" class="w-full h-full object-cover">
                </div>

                <h4 class="text-blue-900 font-black text-xl uppercase italic leading-tight px-2">{{ $kades->name }}</h4>
                <div class="inline-block px-6 py-2 bg-blue-900 rounded-full mt-4 shadow-lg shadow-blue-100">
                    <p class="text-white font-bold text-[11px] uppercase tracking-widest">
                        {{ $kades->position }}
                    </p>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-100">
                    <span class="text-blue-900 font-black text-[10px] uppercase tracking-widest group-hover:text-orange-500 transition-colors">
                        Lihat Profil Pimpinan <i class="fas fa-arrow-right ml-2"></i>
                    </span>
                </div>
            </div>
        @endif
    </div>

    {{-- 2. PERANGKAT DESA LAINNYA (Slider) --}}
    <div class="relative">
        <h3 class="text-blue-900 font-black uppercase text-sm tracking-[0.2em] mb-8 border-l-4 border-orange-500 pl-4">
            Perangkat & Aparatur Desa
        </h3>

        <div class="swiper mySwiper pb-16" data-aos="zoom-in">
            <div class="swiper-wrapper">
                {{-- skip(1) untuk melewati Kepala Desa yang sudah tampil di atas --}}
                @foreach($officials->skip(1) as $s)
                <div class="swiper-slide h-auto py-10">
                    <div @click="
                            openModal = true; 
                            selectedUser = { 
                                name: {{ json_encode($s->name) }}, 
                                pos: {{ json_encode($s->position) }}, 
                                photo: '{{ $s->photo }}', 
                                profile: {{ json_encode($s->profile) }},
                                task: {{ json_encode($s->task_function ?? 'Melaksanakan tugas sesuai jabatan.') }}
                            }
                         "
                        class="group relative bg-white p-6 rounded-[2.5rem] shadow-xl border border-gray-100 text-center cursor-pointer transform hover:-translate-y-2 transition-all duration-300 mx-2 h-full flex flex-col justify-between">

                        <div>
                            <div class="w-40 h-40 mx-auto bg-slate-100 rounded-[2rem] mb-6 overflow-hidden border-4 border-white shadow-lg group-hover:border-orange-100 transition-colors">
                                <img src="{{ $s->photo }}" class="w-full h-full object-cover">
                            </div>

                            <h4 class="text-blue-900 font-black text-lg uppercase leading-tight px-2">{{ $s->name }}</h4>
                            <div class="inline-block px-4 py-1 bg-orange-100 rounded-full mt-3">
                                <p class="text-orange-600 font-bold text-[10px] uppercase tracking-widest">
                                    {{ $s->position }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <span class="text-blue-900 font-black text-[9px] uppercase tracking-widest group-hover:text-orange-500 transition-colors">
                                Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Navigation & Pagination --}}
            <div class="swiper-button-next !text-blue-900"></div>
            <div class="swiper-button-prev !text-blue-900"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- 3. MODAL PROFIL DINAMIS (Alpine.js) --}}
    <div x-show="openModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95" 
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200" 
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-blue-900/60 backdrop-blur-sm" x-cloak>

        <div @click.away="openModal = false" class="bg-white w-full max-w-md rounded-[2.5rem] overflow-hidden shadow-2xl relative">
            <button @click="openModal = false" class="absolute right-4 top-4 w-8 h-8 bg-white/20 hover:bg-orange-500 rounded-full flex items-center justify-center text-white transition-all z-20 backdrop-blur-md border border-white/30">
                <i class="fas fa-times text-sm"></i>
            </button>

            <div class="relative h-28 bg-blue-900">
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                <div class="absolute -bottom-1 left-0 right-0 h-12 bg-gradient-to-t from-white to-transparent"></div>
            </div>

            <div class="px-6 pb-8 -mt-16 relative z-10 text-center">
                <div class="w-32 h-32 mx-auto rounded-[2rem] border-4 border-white overflow-hidden shadow-lg bg-white mb-3">
                    <img :src="selectedUser.photo" class="w-full h-full object-cover">
                </div>

                <h3 x-text="selectedUser.name" class="text-xl font-black text-blue-900 uppercase italic"></h3>
                <p x-text="selectedUser.pos" class="text-orange-500 font-bold text-[10px] uppercase tracking-widest mt-1"></p>

               {{-- Profil Singkat --}}
                <div class="mt-5 text-[12px] text-gray-600 px-2">
                    <h5
                        class="text-blue-900 font-black text-[9px] uppercase tracking-widest mb-2 flex items-center gap-2 text-left">
                        <i class="fas fa-id-card text-orange-500"></i>Profil Singkat
                    </h5>

                    <div class="grid grid-cols-[100px_10px_1fr] gap-y-1 leading-snug">
                        <template x-for="line in selectedUser.profile.split('\n')" :key="line">
                            <template x-if="line.includes(':')">
                                <div class="contents">
                                    <div class="font-bold text-gray-700 text-left" x-text="line.split(':')[0]"></div>
                                    <div class="text-center">:</div>
                                    <div class="text-gray-600 text-left"
                                        x-text="line.split(':').slice(1).join(':').trim()"></div>
                                </div>
                            </template>
                        </template>
                    </div>
                </div>

                {{-- TUGAS & FUNGSI (Ukuran teks dikecilkan) --}}
                <div class="mt-5 text-left bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    <h5
                        class="text-blue-900 font-black text-[9px] uppercase tracking-widest mb-2 flex items-center gap-2">
                        <i class="fas fa-briefcase text-orange-500"></i> Tugas & Fungsi
                    </h5>
                    <p x-text="selectedUser.task" class="text-gray-600 text-[11px] leading-relaxed font-medium italic">
                    </p>
                </div>

                <button @click="openModal = false" class="mt-6 w-full py-3 bg-blue-900 text-white font-black rounded-xl uppercase text-[9px] tracking-[0.2em] hover:bg-orange-500 transition-all shadow-md">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>

{{-- Inisialisasi Swiper --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: false, {{-- Dimatikan agar tidak duplikat jika jumlah anggota sedikit --}}
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    });
</script>
@endsection