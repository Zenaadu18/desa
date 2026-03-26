@extends('layouts.app')

@section('content')
    {{-- 1. HERO SLIDER (GALERI) - Glassmorphism Style --}}
    <section class="relative h-[400px] md:h-[600px] overflow-hidden group">
        <div id="hero-slider" class="relative w-full h-full">
            @forelse($galeris as $index => $galeri)
                <div class="my-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index == 0 ? 'opacity-100' : 'opacity-0' }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 via-transparent to-black/20 z-10"></div>
                    <img src="{{ asset('storage/galeri/' . $galeri->foto) }}" class="w-full h-full object-cover transform scale-105 transition-transform duration-[5000ms]" alt="{{ $galeri->judul }}">
                    
                    {{-- Caption Galeri --}}
                    <div class="absolute bottom-20 left-0 w-full z-20 px-6 md:px-12">
                        <div class="container mx-auto">
                            <span class="bg-orange-500 text-white text-[10px] font-bold px-4 py-1 rounded-full uppercase tracking-widest mb-4 inline-block shadow-lg">Sorotan Utama</span>
                            <h1 class="text-white text-3xl md:text-5xl font-black leading-tight max-w-3xl drop-shadow-2xl">
                                {{ $galeri->judul }}
                            </h1>
                        </div>
                    </div>
                </div>
            @empty
                <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                    <img src="https://via.placeholder.com/1920x1080?text=BAPENDA+NTT" class="opacity-30">
                </div>
            @endforelse
        </div>

        {{-- Navigation Dots --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-3 z-30">
            @foreach($galeris as $index => $galeri)
                <button type="button" onclick="setSlide({{ $index }})" 
                    class="nav-dot w-12 h-1.5 rounded-full {{ $index == 0 ? 'bg-white' : 'bg-white/30' }} transition-all duration-300">
                </button>
            @endforeach
        </div>
    </section>

 {{-- 2. BERITA TERKINI - Modern Card Slider --}}
<section class="py-12 bg-gray-50 overflow-hidden">
    <div class="container mx-auto px-4 md:px-12">
        <div class="flex items-center justify-between mb-8">
            <div class="border-l-4 border-blue-900 pl-4">
                <h2 class="text-2xl md:text-3xl font-black text-blue-900 uppercase tracking-tight">
                    Berita <span class="text-orange-500">Terkini</span>
                </h2>
            </div>
            <a href="{{ route('berita.index') }}" class="text-xs font-bold text-blue-900 hover:text-orange-600 transition-all uppercase tracking-widest flex items-center">
                Semua Berita <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        {{-- BAGIAN YANG DIUBAH AGAR KE TENGAH --}}
        <div class="relative max-w-5xl mx-auto flex items-center justify-center">
            {{-- Tombol Prev --}}
            <button onclick="moveNews('prev')" class="absolute -left-2 md:-left-8 top-1/2 -translate-y-1/2 z-30 bg-white shadow-lg rounded-full w-12 h-12 text-gray-600 hover:bg-blue-900 hover:text-white transition-all transform active:scale-90 border border-gray-100 flex items-center justify-center">
                <i class="fas fa-chevron-left text-sm"></i>
            </button>

            {{-- Container Slider --}}
            <div class="w-full overflow-hidden px-2">
                {{-- news-wrapper JANGAN diubah ID-nya --}}
                <div id="news-wrapper" class="flex transition-transform duration-500 ease-in-out gap-6 py-4">
                    @foreach($beritas as $item)
                        {{-- LEBAR CARD DISESUAIKAN AGAR PAS 3 DI TENGAH --}}
                        <div class="news-card w-[280px] md:w-[300px] bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 flex-shrink-0 border border-gray-200 flex flex-col group overflow-hidden">
                            
                            {{-- FOTO (MEMPERTAHANKAN FUNGSI ASLI ANDA) --}}
                            <div class="relative h-44 overflow-hidden rounded-t-xl">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/berita/' . $item->gambar) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item->judul }}">
                                @else
                                    <img src="https://via.placeholder.com/400x250?text=BAPENDA+NTT" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="bg-blue-900/80 backdrop-blur-sm text-white text-[9px] px-2 py-1 rounded shadow-sm font-bold">
                                        {{ $item->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            {{-- KONTEN --}}
                            <div class="p-5 flex flex-col flex-grow bg-white">
                                <h3 class="font-bold text-gray-800 text-base mb-2 line-clamp-2 leading-snug group-hover:text-blue-900 transition-colors" style="min-height: 2.75rem;">
                                    {{ $item->judul }}
                                </h3>
                                
                                <p class="text-gray-500 text-xs mb-4 line-clamp-2 leading-relaxed flex-grow">
                                    {{ Str::limit(strip_tags($item->konten), 90) }}
                                </p>

                                <div class="pt-3 border-t border-gray-50">
                                    <a href="{{ route('berita.show', $item->slug) }}" class="text-blue-900 font-extrabold text-[10px] uppercase tracking-widest hover:text-orange-500 transition-colors flex items-center gap-1.5">
                                        Selengkapnya <i class="fas fa-chevron-right text-[8px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tombol Next --}}
            <button onclick="moveNews('next')" class="absolute -right-2 md:-right-8 top-1/2 -translate-y-1/2 z-30 bg-white shadow-lg rounded-full w-12 h-12 text-gray-600 hover:bg-blue-900 hover:text-white transition-all transform active:scale-90 border border-gray-100 flex items-center justify-center">
                <i class="fas fa-chevron-right text-sm"></i>
            </button>
        </div>
    </div>
</section>

    
    <section id="layanan" class="py-20 bg-gray-50 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-100 rounded-full blur-3xl opacity-50 translate-x-1/4 translate-y-1/4"></div>

        <div class="container mx-auto px-6 md:px-12 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-blue-900 text-3xl md:text-4xl font-black uppercase tracking-tighter mb-4">
                    Layanan <span class="text-orange-500">Informasi</span>
                </h2>
                <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto font-medium">
                    Akses cepat dan mudah untuk berbagai kebutuhan administrasi aset serta layanan publik digital Provinsi NTT dalam satu pintu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-2xl hover:shadow-blue-200/50 hover:-translate-y-3 transition-all duration-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-blue-900 mb-3 uppercase tracking-tight">Info Pajak Kendaraan</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">
                        Cek besaran nilai pajak kendaraan bermotor (PKB) Anda secara real-time melalui sistem integrasi database Samsat.
                    </p>
                    <a href="{{ route('info.pkb') }}" class="inline-flex items-center text-blue-600 font-bold text-sm tracking-wide group-hover:gap-3 transition-all">
                        Cek Sekarang <i class="fas fa-arrow-right ml-2 opacity-0 group-hover:opacity-100 transition-all"></i>
                    </a>
                </div>

                <div class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-2xl hover:shadow-orange-200/50 hover:-translate-y-3 transition-all duration-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-blue-900 mb-3 uppercase tracking-tight">Pajak Online</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">
                        Lakukan pembayaran pajak tanpa antre melalui kanal perbankan digital, ATM, dan merchant terpercaya lainnya.
                    </p>
                    <a href="{{ route('layanan.bayar-online') }}" class="inline-flex items-center text-orange-600 font-bold text-sm tracking-wide group-hover:gap-3 transition-all">
                        Info Pembayaran <i class="fas fa-arrow-right ml-2 opacity-0 group-hover:opacity-100 transition-all"></i>
                    </a>
                </div>

                <div class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-2xl hover:shadow-green-200/50 hover:-translate-y-3 transition-all duration-500">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 text-white rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-blue-900 mb-3 uppercase tracking-tight">Lokasi Layanan</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">
                        Temukan titik lokasi kantor Samsat, Samsat Keliling, dan layanan unggulan lainnya yang tersebar di wilayah NTT.
                    </p>
                    <a href="{{ route('info.lokasi-samsat') }}" class="inline-flex items-center text-green-700 font-bold text-sm tracking-wide group-hover:gap-3 transition-all">
                        Lihat Peta <i class="fas fa-arrow-right ml-2 opacity-0 group-hover:opacity-100 transition-all"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section id="statistik" class="py-20 bg-blue-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-5 pointer-events-none flex items-center justify-center">
            <i class="fas fa-chart-pie text-[600px] text-white"></i>
        </div>

        <div class="container mx-auto px-6 md:px-12 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-white text-3xl md:text-4xl font-black uppercase tracking-tighter mb-4">
                    Capaian <span class="text-orange-400">& Statistik</span>
                </h2>
                <div class="w-24 h-1.5 bg-orange-500 mx-auto rounded-full mb-6"></div>
                <p class="text-blue-100 max-w-2xl mx-auto font-medium opacity-80">
                    Monitoring transparan realisasi pendapatan dan pemeliharaan aset Pemerintah Provinsi NTT.
                </p>
            </div>

            <div class="mb-16">
                <div class="flex items-center gap-4 mb-8">
                    <div class="h-8 w-1.5 bg-green-400 rounded-full"></div>
                    <h3 class="text-white text-xl font-black uppercase tracking-widest">Pendapatan & Retribusi</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/10 hover:border-green-400/50 transition-all group">
                        <div class="flex justify-between items-start mb-4">
                            <div class="text-green-400 text-3xl"><i class="fas fa-coins"></i></div>
                            <span class="text-[10px] bg-green-500/20 text-green-400 px-3 py-1 rounded-full font-black uppercase">Real-time</span>
                        </div>
                        <div class="text-4xl font-black text-white mb-1 tracking-tighter">92.4%</div>
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-widest">Realisasi Pajak Daerah</p>
                        <div class="mt-4 w-full bg-white/10 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-green-400 h-full rounded-full" style="width: 92.4%"></div>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/10 hover:border-blue-400/50 transition-all group">
                        <div class="flex justify-between items-start mb-4">
                            <div class="text-blue-400 text-3xl"><i class="fas fa-vault"></i></div>
                        </div>
                        <div class="text-3xl font-black text-white mb-1 tracking-tighter">Rp 1.25 T</div>
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-widest">Total PAD Masuk</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/10 hover:border-orange-400/50 transition-all group">
                        <div class="flex justify-between items-start mb-4">
                            <div class="text-orange-400 text-3xl"><i class="fas fa-receipt"></i></div>
                        </div>
                        <div class="text-3xl font-black text-white mb-1 tracking-tighter">88.2%</div>
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-widest">Capaian Retribusi</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-4 mb-8">
                    <div class="h-8 w-1.5 bg-orange-500 rounded-full"></div>
                    <h3 class="text-white text-xl font-black uppercase tracking-widest">Manajemen Aset (BMD)</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-slate-800/40 p-6 rounded-2xl border border-white/5 hover:bg-slate-800/60 transition-all">
                        <i class="fas fa-city text-orange-400 text-2xl mb-4"></i>
                        <div class="text-2xl font-black text-white tracking-tighter">8.421</div>
                        <p class="text-blue-300 text-[10px] font-bold uppercase tracking-widest">Total Item Aset</p>
                    </div>

                    <div class="bg-slate-800/40 p-6 rounded-2xl border border-white/5 hover:bg-slate-800/60 transition-all">
                        <i class="fas fa-car-side text-blue-400 text-2xl mb-4"></i>
                        <div class="text-2xl font-black text-white tracking-tighter">1.250</div>
                        <p class="text-blue-300 text-[10px] font-bold uppercase tracking-widest">Unit Kendaraan</p>
                    </div>

                    <div class="bg-slate-800/40 p-6 rounded-2xl border border-white/5 hover:bg-slate-800/60 transition-all">
                        <i class="fas fa-file-contract text-purple-400 text-2xl mb-4"></i>
                        <div class="text-2xl font-black text-white tracking-tighter">456</div>
                        <p class="text-blue-300 text-[10px] font-bold uppercase tracking-widest">Tanah Bersertifikat</p>
                    </div>

                    <div class="bg-slate-800/40 p-6 rounded-2xl border border-white/5 hover:bg-slate-800/60 transition-all">
                        <i class="fas fa-check-double text-green-400 text-2xl mb-4"></i>
                        <div class="text-2xl font-black text-white tracking-tighter">91%</div>
                        <p class="text-blue-300 text-[10px] font-bold uppercase tracking-widest">Aset Kondisi Baik</p>
                    </div>
                </div>
            </div>

            <div class="mt-20 flex flex-wrap justify-center gap-4">
                <a href="{{ route('info.pad') }}" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-black py-4 px-8 rounded-2xl shadow-xl transition-all hover:-translate-y-1 text-sm uppercase tracking-widest">
                    Laporan Pajak <i class="fas fa-chart-bar ml-3"></i>
                </a>
                <a href="{{ route('info.aset') }}" class="inline-flex items-center bg-white text-blue-900 font-black py-4 px-8 rounded-2xl shadow-xl transition-all hover:-translate-y-1 text-sm uppercase tracking-widest">
                    Detail Aset <i class="fas fa-boxes ml-3"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="tata-cara" class="py-20 bg-white">
        <div class="container mx-auto px-6 md:px-12">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 border-l-8 border-orange-500 pl-6">
                <div>
                    <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">Tata Cara <span class="text-orange-500">Pembayaran</span></h2>
                    <p class="text-gray-500 mt-2 font-medium">Panduan langkah demi langkah pembayaran pajak daerah Provinsi NTT</p>
                </div>
                <div class="hidden md:block">
                    <i class="fas fa-wallet text-5xl text-gray-100"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:border-blue-500 transition-all duration-500 group">
                    <div class="flex items-center justify-between mb-8">
                        <div class="bg-blue-600 text-white w-12 h-12 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                            <i class="fas fa-university text-xl"></i>
                        </div>
                        <span class="text-xs font-bold bg-blue-100 text-blue-600 px-3 py-1 rounded-full uppercase">Via Bank / ATM</span>
                    </div>
                    
                    <h3 class="text-xl font-extrabold text-blue-900 mb-6">ATM / Mobile Banking</h3>
                    
                    <div class="space-y-6 mb-8">
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-blue-900 text-white text-[10px] flex items-center justify-center font-bold">1</span>
                            <p class="text-sm text-gray-600">Pilih menu <span class="font-bold">Pembayaran</span> > MPN / Pajak Daerah.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-blue-900 text-white text-[10px] flex items-center justify-center font-bold">2</span>
                            <p class="text-sm text-gray-600">Masukkan <span class="font-bold">Kode Bayar</span> yang didapat dari aplikasi/SMS.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-blue-900 text-white text-[10px] flex items-center justify-center font-bold">3</span>
                            <p class="text-sm text-gray-600">Konfirmasi data kendaraan dan simpan <span class="font-bold">Struk/Bukti</span>.</p>
                        </div>
                    </div>

                    <a href="/panduan/bank" class="block text-center py-3 bg-white border-2 border-blue-900 text-blue-900 font-bold rounded-xl hover:bg-blue-900 hover:text-white transition-all text-sm shadow-sm">
                        Selengkapnya
                    </a>
                </div>

                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:border-orange-500 transition-all duration-500 group">
                    <div class="flex items-center justify-between mb-8">
                        <div class="bg-orange-500 text-white w-12 h-12 rounded-xl flex items-center justify-center shadow-lg shadow-orange-200">
                            <i class="fas fa-store text-xl"></i>
                        </div>
                        <span class="text-xs font-bold bg-orange-100 text-orange-600 px-3 py-1 rounded-full uppercase">Via Retail</span>
                    </div>
                    
                    <h3 class="text-xl font-extrabold text-blue-900 mb-6">Indomaret / Alfamart</h3>
                    
                    <div class="space-y-6 mb-8">
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-orange-500 text-white text-[10px] flex items-center justify-center font-bold">1</span>
                            <p class="text-sm text-gray-600">Tunjukkan <span class="font-bold">Nomor Polisi</span> atau Kode Bayar ke kasir.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-orange-500 text-white text-[10px] flex items-center justify-center font-bold">2</span>
                            <p class="text-sm text-gray-600">Bayar sesuai nominal yang tertera di sistem kasir.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-orange-500 text-white text-[10px] flex items-center justify-center font-bold">3</span>
                            <p class="text-sm text-gray-600">Kasir memberikan <span class="font-bold">Bukti Bayar</span> sah (Tanda Terima).</p>
                        </div>
                    </div>

                    <a href="/panduan/retail" class="block text-center py-3 bg-white border-2 border-orange-500 text-orange-600 font-bold rounded-xl hover:bg-orange-500 hover:text-white transition-all text-sm shadow-sm">
                        Selengkapnya
                    </a>
                </div>

                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 hover:border-green-600 transition-all duration-500 group">
                    <div class="flex items-center justify-between mb-8">
                        <div class="bg-green-600 text-white w-12 h-12 rounded-xl flex items-center justify-center shadow-lg shadow-green-200">
                            <i class="fas fa-mobile-alt text-xl"></i>
                        </div>
                        <span class="text-xs font-bold bg-green-100 text-green-600 px-3 py-1 rounded-full uppercase">Via E-Wallet</span>
                    </div>
                    
                    <h3 class="text-xl font-extrabold text-blue-900 mb-6">Tokopedia / Signal</h3>
                    
                    <div class="space-y-6 mb-8">
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-green-600 text-white text-[10px] flex items-center justify-center font-bold">1</span>
                            <p class="text-sm text-gray-600">Buka menu <span class="font-bold">Samsat</span> di aplikasi favorit Anda.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-green-600 text-white text-[10px] flex items-center justify-center font-bold">2</span>
                            <p class="text-sm text-gray-600">Masukkan <span class="font-bold">Data Kendaraan</span> & NIK pemilik.</p>
                        </div>
                        <div class="flex gap-4">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-green-600 text-white text-[10px] flex items-center justify-center font-bold">3</span>
                            <p class="text-sm text-gray-600">Lakukan pembayaran dengan saldo atau <span class="font-bold">Transfer</span>.</p>
                        </div>
                    </div>

                    <a href="/panduan/digital" class="block text-center py-3 bg-white border-2 border-green-600 text-green-600 font-bold rounded-xl hover:bg-green-600 hover:text-white transition-all text-sm shadow-sm">
                        Selengkapnya
                    </a>
                </div>

            </div>
        </div>
    </section>
@endsection
@push('scripts')
<script>
    // --- Logic untuk Hero Slider (PERTАНANKAN ASLI ANDA) ---
    let currentSlide = 0;
    const slides = document.querySelectorAll('.my-slide');
    const dots = document.querySelectorAll('.nav-dot');

    if(slides.length > 0) {
        function setSlide(index) {
            slides[currentSlide].classList.replace('opacity-100', 'opacity-0');
            if(dots.length > 0) dots[currentSlide].classList.replace('bg-white', 'bg-white/30');
            
            currentSlide = index;
            
            slides[currentSlide].classList.replace('opacity-0', 'opacity-100');
            if(dots.length > 0) dots[currentSlide].classList.replace('bg-white/30', 'bg-white');
        }

        setInterval(() => {
            let next = (currentSlide + 1) % slides.length;
            setSlide(next);
        }, 5000);
    }

    // --- Logic untuk News Slider (DIPERBAIKI AGAR PAS 3 DI TENGAH) ---
    let scrollPos = 0;
    const wrapper = document.getElementById('news-wrapper');
    
    function moveNews(direction) {
        if (!wrapper) return;

        // Ambil elemen card pertama untuk menghitung lebar secara dinamis
        const firstCard = wrapper.querySelector('.news-card');
        if (!firstCard) return;

        const containerWidth = wrapper.parentElement.clientWidth;
        // Hitung lebar card + gap (24px dari gap-6)
        const cardFullWidth = firstCard.offsetWidth + 24; 
        const maxScroll = wrapper.scrollWidth - containerWidth;

        if (direction === 'next') {
            // Jika sudah di ujung, kembali ke awal. Jika belum, geser.
            if (scrollPos >= maxScroll - 10) { 
                scrollPos = 0;
            } else {
                scrollPos = Math.min(scrollPos + cardFullWidth, maxScroll);
            }
        } else {
            // Jika di awal, lompat ke paling ujung. Jika tidak, geser balik.
            if (scrollPos <= 0) {
                scrollPos = maxScroll;
            } else {
                scrollPos = Math.max(scrollPos - cardFullWidth, 0);
            }
        }
        
        // Transformasi menggunakan nilai negatif untuk menggeser ke kiri
        wrapper.style.transform = `translateX(-${scrollPos}px)`;
    }

    // Opsional: Reset posisi jika layar di-resize agar tidak berantakan
    window.addEventListener('resize', () => {
        if(wrapper) {
            scrollPos = 0;
            wrapper.style.transform = `translateX(0px)`;
        }
    });
</script>
@endpush