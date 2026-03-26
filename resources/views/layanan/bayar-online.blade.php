@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    {{-- HERO SECTION --}}
    <div class="bg-blue-900 py-20 px-4 relative overflow-hidden">
        {{-- Decorative Elements --}}
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-800 rounded-full blur-3xl opacity-50 -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-orange-500 rounded-full blur-3xl opacity-10 -ml-20 -mb-20">
        </div>

        <div class="max-w-6xl mx-auto text-center relative z-10">
            <div
                class="inline-block bg-orange-500 text-white px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.4em] mb-8 shadow-xl shadow-orange-500/20">
                Digitalisasi Layanan Publik
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white mb-6 uppercase tracking-tighter leading-[0.9]">
                Pajak Dalam <br><span class="text-orange-400 italic">Satu Genggaman</span>
            </h1>
            <p class="text-blue-100 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed opacity-80">
                Melalui Aplikasi <span class="text-white font-bold underline decoration-orange-500 decoration-4">PRO
                    NTT</span>, kewajiban pajak Anda kini lebih transparan, cepat, dan aman.
            </p>
        </div>
    </div>

    {{-- CONTENT CARD --}}
    <div class="max-w-7xl mx-auto px-4 -mt-16 pb-24 relative z-20">
        <div class="bg-white rounded-[3.5rem] shadow-2xl p-8 md:p-16 border border-white">

            <div class="flex flex-col lg:flex-row gap-16 items-center">
                {{-- LEFT SIDE: DESCRIPTION --}}
                <div class="flex-1 space-y-8">
                    <div class="space-y-4">
                        <h2 class="text-4xl font-black text-slate-900 leading-tight uppercase tracking-tighter">
                            Mengenal <span class="text-blue-900">PRO NTT</span>
                        </h2>
                        <div class="h-2 w-24 bg-orange-500 rounded-full"></div>
                    </div>

                    <div class="space-y-6 text-slate-600 font-medium leading-relaxed text-justify">
                        <p>
                            Sebagai bentuk komitmen Pemerintah Provinsi Nusa Tenggara Timur dalam menghadirkan pelayanan
                            publik yang modern,
                            <span class="text-blue-900 font-bold">BAPENDA NTT</span> menghadirkan <strong
                                class="text-slate-900">PRO NTT (Pajak dan Retribusi Online)</strong>.
                            Aplikasi ini dirancang untuk menjawab tantangan geografis kepulauan kita, memberikan akses
                            tanpa batas bagi wajib pajak.
                        </p>

                        <p>
                            Saat ini, PRO NTT telah terintegrasi penuh dengan <span
                                class="text-blue-900 font-bold">M-Banking Bank NTT</span>,
                            menjamin keamanan transaksi Anda. Cukup verifikasi data kendaraan Anda dan bayar langsung
                            tanpa perlu mengantre di kantor Samsat.
                        </p>
                    </div>

                    {{-- INNOVATION BOX --}}
                    <div
                        class="bg-slate-50 border-l-8 border-orange-500 p-8 rounded-[2rem] shadow-sm relative overflow-hidden group">
                        <i
                            class="fas fa-rocket absolute -right-4 -bottom-4 text-8xl text-slate-100 group-hover:text-orange-100 transition-colors"></i>
                        <h4
                            class="text-blue-900 font-black uppercase text-xs tracking-widest flex items-center mb-3 relative z-10">
                            <i class="fas fa-lightbulb mr-2 text-orange-500"></i> Inovasi Masa Depan
                        </h4>
                        <p class="text-slate-500 text-sm leading-relaxed relative z-10 italic">
                            Kami sedang mengembangkan integrasi dengan <strong>Bank Nasional lainnya</strong> dan fitur
                            <span class="text-orange-600 font-bold">Paylater</span> untuk memberikan fleksibilitas
                            pembayaran bagi masyarakat NTT.
                        </p>
                    </div>

                    {{-- APP STORE BUTTONS --}}
                    <div class="flex flex-wrap gap-6 pt-4 items-center">
                        <a href="https://play.google.com/store/apps/details?id=com.iwana.betantt"
                            class="group flex items-center bg-slate-900 text-white px-8 py-4 rounded-2xl hover:bg-orange-500 transition-all shadow-xl shadow-slate-900/20 hover:shadow-orange-500/20 active:scale-95">
                            <i class="fab fa-google-play text-3xl mr-4 group-hover:scale-110 transition-transform"></i>
                            <div class="text-left">
                                <div class="text-[9px] font-black uppercase tracking-widest opacity-60">Get it on</div>
                                <div class="text-lg font-black leading-none">Google Play</div>
                            </div>
                        </a>
                        <div
                            class="flex items-center gap-3 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                            <div
                                class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-900">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            Verified by Bank NTT
                        </div>
                    </div>
                </div>

                {{-- RIGHT SIDE: MOCKUP --}}
                <div class="w-full lg:w-1/3" x-data="{ 
                            active: 0, 
                            images: [
                                '{{ asset('img/mockup-pro/mock-app-2.png') }}',
                                '{{ asset('img/mockup-pro/mock-app-1.png') }}',
                                '{{ asset('img/mockup-pro/mock-app-3.png') }}',
                                '{{ asset('img/mockup-pro/mock-app-4.png') }}',
                                '{{ asset('img/mockup-pro/mock-app-5.png') }}',
                                '{{ asset('img/mockup-pro/mock-app-6.png') }}'
                            ],
                            next() { this.active = (this.active + 1) % this.images.length }
                        }">
                    <div class="relative group cursor-pointer" @click="next()">
                        {{-- Efek Glow di Belakang --}}
                        <div
                            class="absolute inset-0 bg-blue-600 rounded-full blur-[80px] opacity-10 group-hover:opacity-25 transition-opacity duration-500">
                        </div>

                        {{-- Image Display dengan Transition --}}
                        <template x-for="(img, index) in images" :key="index">
                            <img :src="img" x-show="active === index"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 scale-90 rotate-3"
                                x-transition:enter-end="opacity-100 scale-100 rotate-0"
                                class="relative z-10 w-full max-w-[300px] md:max-w-[320px] mx-auto drop-shadow-[0_35px_35px_rgba(0,0,0,0.2)] transform group-hover:-translate-y-4 transition-transform duration-700"
                                alt="Mockup PRO NTT">
                        </template>

                        {{-- Indikator Gambar (Opsional) --}}
                        <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 flex space-x-2 z-20">
                            <template x-for="(img, index) in images" :key="index">
                                <div :class="active === index ? 'bg-blue-600 w-6' : 'bg-gray-300 w-2'"
                                    class="h-2 rounded-full transition-all duration-300"></div>
                            </template>
                        </div>

                        {{-- Petunjuk Klik --}}
                        <div
                            class="absolute inset-0 z-20 flex items-center justify-between px-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            {{-- Tombol Kiri --}}
                            <button @click="prev()"
                                class="bg-white/20 hover:bg-white/40 backdrop-blur-md p-3 rounded-full shadow-lg border border-white/30 text-blue-900 transition-all transform hover:scale-110">
                                <i class="fas fa-chevron-left"></i>
                            </button>

                            {{-- Tombol Kanan --}}
                            <button @click="next()"
                                class="bg-white/20 hover:bg-white/40 backdrop-blur-md p-3 rounded-full shadow-lg border border-white/30 text-blue-900 transition-all transform hover:scale-110">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEPS SECTION --}}
            <div class="mt-28 border-t border-slate-100 pt-20">
                <div class="text-center mb-16">
                    <h3 class="text-3xl font-black text-slate-900 uppercase tracking-tighter">Langkah <span
                            class="text-orange-500 italic">Pembayaran</span></h3>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.4em] mt-2">Proses Kilat Kurang
                        Dari 5 Menit</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    @php
                    $steps = [
                    ['no' => '01', 'title' => 'UNDUH & DAFTAR', 'desc' => 'Download PRO NTT di PlayStore dan registrasi
                    menggunakan NIK sesuai KTP.', 'icon' => 'fa-download'],
                    ['no' => '02', 'title' => 'CEK TAGIHAN', 'desc' => 'Masukkan Nomor Polisi untuk mendapatkan Kode
                    Billing (Kode Bayar).', 'icon' => 'fa-search-dollar'],
                    ['no' => '03', 'title' => 'BAYAR & SELESAI', 'desc' => 'Gunakan M-Banking Bank NTT untuk membayar
                    sesuai kode yang muncul.', 'icon' => 'fa-check-circle'],
                    ];
                    @endphp

                    @foreach($steps as $step)
                    <div class="relative group">
                        <div
                            class="absolute -top-6 -left-4 text-7xl font-black text-slate-50 group-hover:text-orange-50 transition-colors z-0">
                            {{ $step['no'] }}</div>
                        <div class="relative z-10">
                            <div
                                class="w-16 h-16 bg-white shadow-lg rounded-2xl flex items-center justify-center mb-6 border border-slate-50 group-hover:bg-blue-900 group-hover:text-white transition-all duration-500">
                                <i class="fas {{ $step['icon'] }} text-xl"></i>
                            </div>
                            <h5
                                class="font-black text-slate-900 uppercase tracking-wide mb-3 text-sm group-hover:text-orange-500 transition-colors">
                                {{ $step['title'] }}</h5>
                            <p class="text-xs font-bold text-slate-400 leading-relaxed uppercase tracking-tighter">{{
                                $step['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection