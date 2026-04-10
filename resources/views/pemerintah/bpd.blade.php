@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
{{-- x-data Alpine.js untuk mengontrol Modal --}}
<div x-data="{ 
        openModal: false, 
        selectedUser: { name: '', pos: '', photo: '', profile: '', task: '' } 
    }" class="py-12 bg-slate-50 min-h-screen">

    <div class="max-w-6xl mx-auto px-4">
        {{-- 1. HERO / HEADER SECTION --}}
        <div class="bg-blue-900 rounded-[3rem] p-8 md:p-12 text-white mb-12 relative overflow-hidden shadow-2xl" data-aos="fade-up">
            <div class="relative z-10">
                <span class="text-orange-400 font-black text-xs uppercase tracking-[0.3em] mb-4 block">Lembaga Legislatif Desa</span>
                <h2 class="text-3xl md:text-5xl font-black italic uppercase tracking-tighter mb-4">Badan <span class="text-orange-500">Permusyawaratan</span> Desa</h2>
                <p class="text-blue-100 max-w-2xl text-sm leading-relaxed opacity-80">
                    Menampung dan menyalurkan aspirasi masyarakat serta melakukan pengawasan kinerja Kepala Desa.
                </p>
            </div>
            <i class="fas fa-gavel absolute -right-4 -bottom-4 text-white/5 text-9xl rotate-12"></i>
        </div>

        {{-- 2. KETUA BPD (Statis, Tidak Slide) --}}
        <div class="mb-20">
            <h3 class="text-blue-900 font-black uppercase text-sm tracking-[0.2em] text-center mb-10 flex items-center justify-center gap-4">
                <div class="h-[2px] w-10 bg-orange-500"></div>
                Ketua BPD
                <div class="h-[2px] w-10 bg-orange-500"></div>
            </h3>
            
            @if($bpdMembers->count() > 0)
                @php $ketua = $bpdMembers->first(); @endphp
                <div class="flex justify-center">
                    <div @click="
        openModal = true; 
        selectedUser = { 
            name: {{ json_encode($ketua->name) }}, 
            pos: {{ json_encode($ketua->position) }}, 
            photo: '{{ $ketua->photo }}', 
            profile: {{ json_encode($ketua->profile) }},
            task: {{ json_encode($ketua->task_function ?? 'Melaksanakan tugas sesuai jabatan.') }}
        }
     "
    class="group bg-white p-8 rounded-[3rem] shadow-xl border border-orange-100 text-center cursor-pointer transform hover:-translate-y-2 transition-all duration-300 max-w-sm w-full">
                        
                        <div class="w-48 h-48 mx-auto bg-slate-100 rounded-[2.5rem] mb-6 overflow-hidden border-4 border-white shadow-lg group-hover:border-orange-500 transition-colors">
                            <img src="{{ $ketua->photo }}" class="w-full h-full object-cover">
                        </div>

                        <h4 class="text-blue-900 font-black text-xl uppercase italic leading-tight">{{ $ketua->name }}</h4>
                        <div class="inline-block px-6 py-1 bg-orange-500 rounded-full mt-3 shadow-lg shadow-orange-200">
                            <p class="text-white font-black text-[10px] uppercase tracking-widest">
                                {{ $ketua->position }}
                            </p>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <span class="text-blue-900 font-black text-[10px] uppercase tracking-widest group-hover:text-orange-500 transition-colors">
                                Lihat Profil Lengkap <i class="fas fa-arrow-right ml-2"></i>
                            </span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- 3. ANGGOTA BPD (Slider) --}}
        <div class="mb-10">
            <h3 class="text-blue-900 font-black uppercase text-sm tracking-[0.2em] mb-8 border-l-4 border-orange-500 pl-4">
                Anggota Lembaga
            </h3>

            <div class="swiper bpdSwiper pb-12">
                <div class="swiper-wrapper">
                    {{-- Skip index 0 karena sudah jadi Ketua di atas --}}
                    @foreach($bpdMembers->skip(1) as $member)
                    <div class="swiper-slide h-auto py-4">
                        <div @click="
        openModal = true; 
        selectedUser = { 
            name: {{ json_encode($member->name) }}, 
            pos: {{ json_encode($member->position) }}, 
            photo: '{{ $member->photo }}', 
            profile: {{ json_encode($member->profile) }},
            task: {{ json_encode($member->task_function ?? 'Melaksanakan tugas sesuai jabatan.') }}
        }
     "
    class="group bg-white p-6 rounded-[2.5rem] shadow-md border border-gray-100 text-center cursor-pointer hover:shadow-xl transition-all h-full flex flex-col justify-between mx-2">
                            
                            <div>
                                <div class="w-32 h-32 mx-auto bg-slate-50 rounded-[2rem] mb-4 overflow-hidden border-4 border-white shadow group-hover:border-blue-100 transition-colors">
                                    <img src="{{ $member->photo }}" class="w-full h-full object-cover">
                                </div>
                                <h4 class="text-blue-900 font-black text-sm uppercase px-2 leading-tight">{{ $member->name }}</h4>
                                <p class="text-orange-500 font-bold text-[9px] uppercase tracking-widest mt-2">{{ $member->position }}</p>
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-50">
                                <span class="text-[9px] font-black uppercase text-blue-900/40 group-hover:text-orange-500 transition-colors">Detail</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                {{-- Pagination & Navigasi Swiper --}}
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next !text-blue-900 !w-8 !h-8 after:!text-sm bg-white shadow-md rounded-full"></div>
                <div class="swiper-button-prev !text-blue-900 !w-8 !h-8 after:!text-sm bg-white shadow-md rounded-full"></div>
            </div>
        </div>
    </div>

    {{-- 4. MODAL DINAMIS (Alpine.js) --}}
    <div x-show="openModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-blue-900/60 backdrop-blur-sm" x-cloak>

        <div @click.away="openModal = false" class="bg-white w-full max-w-md rounded-[3rem] overflow-hidden shadow-2xl relative">
            <button @click="openModal = false" class="absolute right-6 top-6 w-10 h-10 bg-white/10 hover:bg-rose-500 rounded-full flex items-center justify-center text-white z-20 transition-all border border-white/20">
                <i class="fas fa-times"></i>
            </button>

            <div class="h-28 bg-blue-900 relative">
                <div class="absolute -bottom-1 left-0 right-0 h-12 bg-gradient-to-t from-white to-transparent"></div>
            </div>

            <div class="px-8 pb-10 -mt-16 relative z-10 text-center">
                <div class="w-36 h-36 mx-auto rounded-[2.5rem] border-8 border-white overflow-hidden shadow-2xl bg-white mb-4">
                    <img :src="selectedUser.photo" class="w-full h-full object-cover">
                </div>

                <h3 x-text="selectedUser.name" class="text-2xl font-black text-blue-900 uppercase italic"></h3>
                <p x-text="selectedUser.pos" class="text-orange-500 font-black text-[10px] uppercase tracking-widest mt-1"></p>

                <div class="mt-6 text-left">
                    <h5 class="text-blue-900 font-black text-[9px] uppercase tracking-[0.2em] mb-2 flex items-center gap-2">
                        <i class="fas fa-id-card text-orange-500"></i> Profil Singkat
                    </h5>
                    <div class="text-gray-600 text-[11px] leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-100 whitespace-pre-line" x-text="selectedUser.profile"></div>
                </div>

                <div class="mt-4 text-left">
                    <h5 class="text-blue-900 font-black text-[9px] uppercase tracking-[0.2em] mb-2 flex items-center gap-2">
                        <i class="fas fa-briefcase text-orange-500"></i> Tugas & Fungsi
                    </h5>
                    <p x-text="selectedUser.task" class="text-gray-500 text-[11px] leading-relaxed italic font-medium"></p>
                </div>

                <button @click="openModal = false" class="mt-8 w-full py-4 bg-blue-900 text-white font-black rounded-2xl uppercase text-[10px] tracking-[0.3em] hover:bg-orange-500 transition-all shadow-lg">
                    Tutup Profil
                </button>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT SWIPER --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".bpdSwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: false, {{-- Set false agar tidak looping jika anggota sedikit --}}
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 4 }, {{-- Menampilkan 4 anggota di layar besar --}}
            },
        });
    });
</script>

<style>
    [x-cloak] { display: none !important; }
    .swiper-button-next:after, .swiper-button-prev:after { display: none; }
</style>
@endsection