<style>
    [x-cloak] {
        display: none !important;
    }
</style>

{{-- Navbar & Top Bar Gabungan --}}
<nav class="fixed top-0 left-0 w-full z-[9999] transition-all duration-300" x-data="{ 
        mobileMenuOpen: false,
        loggingOut: false, 
        scrolled: false,
        activeL1: null,
        activeL2: null,
        activeL3: null
    }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
    @open-mobile-menu.window="mobileMenuOpen = true">

    {{-- Overlay Loading Full Layar --}}
    <template x-teleport="body">
        <div x-show="loggingOut"
            x-cloak
            class="fixed inset-0 z-[10001] flex flex-col items-center justify-center bg-blue-950/60 backdrop-blur-md">
            <div class="bg-white p-6 rounded-2xl shadow-2xl flex flex-col items-center">
                <div class="w-10 h-10 border-4 border-blue-100 border-t-blue-600 rounded-full animate-spin"></div>
                <p class="mt-4 font-black uppercase text-[10px] tracking-widest text-slate-500">Mengakhiri Sesi...</p>
            </div>
        </div>
    </template>

    {{-- 1. TOP BAR (Hanya Bagian ini yang muncul di Mobile & Desktop) --}}
    <div
        class="lg:hidden bg-gradient-to-r from-blue-950 via-blue-800 to-blue-950 text-white shadow-xl backdrop-blur-sm bg-opacity-90 border-b border-blue-700/50">
        {{-- Tambahkan items-stretch agar semua kolom (flex-1) memiliki tinggi yang sama --}}
        <div class="container mx-auto px-4 flex items-stretch h-14"> {{-- KUNCI: items-stretch & h-14 --}}

            {{-- Sisi Kiri: Hamburger --}}
            <div class="flex-1 flex justify-start items-center">
                <button @click="mobileMenuOpen = true" {{-- Gunakan w-10 h-10 agar simetris (persegi) --}}
                    class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-white/10 transition-colors focus:outline-none border border-white/5">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>

            {{-- Sisi Tengah: Search Bar --}}
            <div class="flex-[3] flex items-center px-2"> {{-- flex-[3] agar lebih lebar sedikit --}}
                <div class="relative w-full group">
                    <input type="text" placeholder="Cari layanan..." {{-- Tinggi input disesuaikan --}}
                        class="w-full bg-white/10 text-white placeholder:text-blue-300 text-[11px] border border-blue-500/30 rounded-full pl-9 pr-4 py-2 focus:ring-2 focus:ring-orange-400 focus:bg-white/20 transition-all shadow-inner">
                    <div
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-blue-300 text-[10px] group-focus-within:text-orange-400">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
            </div>

            {{-- Sisi Kanan: Notifikasi & Logout --}}
            <div class="flex-1 flex justify-end items-center gap-2">
                @auth
                <div class="h-6 w-px bg-blue-700/50 mx-0.5"></div>
                {{-- Tambahkan @submit di sini --}}
                <form method="POST" action="{{ route('logout') }}" @submit="loggingOut = true"
                    class="flex items-center">
                    @csrf
                    <button type="submit"
                        class="w-9 h-9 flex items-center justify-center rounded-full bg-red-500/20 border border-red-500/40 text-red-400 active:scale-90 transition-transform">
                        <i class="fas fa-power-off text-xs"></i>
                    </button>
                </form>
                @endauth
            </div>
        </div>
    </div>

    {{-- 2. DESKTOP NAVBAR (Putih) - Disembunyikan di Mobile --}}
    <div class="bg-white/80 backdrop-blur-md border-b border-slate-100 transition-all duration-300 hidden lg:block"
        :class="scrolled ? 'shadow-xl py-0 bg-white' : 'py-1'">
        <div class="w-full px-4 md:px-12 py-1 flex justify-center items-center">
            {{-- LOGO + NAMA --}}
            <div class="container mx-auto px-4 py-2">
                <div class="flex items-center gap-3 w-max">
                    <img src="{{ asset('img/logo/logo.png') }}"
                        class="h-10 md:h-12 w-auto object-contain"
                        alt="Logo Desa">

                    <div class="leading-tight border-l-2 border-gray-200 pl-3">
                        <h1 class="text-sm md:text-base font-black text-gray-800 uppercase tracking-wider">
                            Desa Camplong II
                        </h1>
                        <p class="text-[10px] md:text-xs text-gray-500 font-semibold uppercase">
                            Kab. Kupang
                        </p>
                    </div>
                </div>
            </div>

            {{-- MENU ITEMS --}}
            <ul class="flex space-x-8 items-center">
                @foreach($public_menus as $menu)
                <li class="relative group">
                    <a href="{{ $menu->children->isNotEmpty() ? 'javascript:void(0)' : ($menu->url ?? '#') }}"
                        class="nav-menu flex items-center py-3 text-lg font-extrabold text-gray-800 hover:text-blue-600 transition-colors tracking-tight">
                        {{ $menu->name }}
                        @if($menu->children->isNotEmpty())
                        <i class="fas fa-chevron-down ml-2 text-[10px] transition-transform group-hover:rotate-180"></i>
                        @endif
                    </a>

                    @if($menu->children->isNotEmpty())
                    <div
                        class="absolute left-0 w-64 bg-white shadow-2xl rounded-b-2xl border-t-4 border-blue-600 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-[110] py-2 mt-1">
                        @foreach($menu->children as $child)
                        <div class="relative group/sub">
                            <a href="{{ $child->children->isNotEmpty() ? 'javascript:void(0)' : ($child->url ?? '#') }}"
                                class="flex items-center justify-between px-6 py-3 text-sm rounded-b-2xl font-bold text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition-all border-l-4 border-transparent hover:border-blue-600">
                                <span class="flex items-center gap-2">
                                    @if($child->icon) <i class="{{ $child->icon }} w-4"></i> @endif
                                    {{ $child->name }}
                                </span>
                                @if($child->children->isNotEmpty())
                                <i class="fas fa-chevron-right text-[10px]"></i>
                                @endif
                            </a>

                            {{-- Dropdown L3 Desktop --}}
                            @if($child->children->isNotEmpty())
                            <div
                                class="absolute left-full top-0 w-64 bg-white shadow-xl rounded-b-2xl opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-300 transform translate-x-2 group-hover/sub:translate-x-0 py-2">
                                @foreach($child->children as $subchild)
                                <div class="relative group/last">
                                    <a href="{{ $subchild->children->isNotEmpty() ? 'javascript:void(0)' : ($subchild->url ?? '#') }}"
                                        class="flex items-center rounded-b-4xl justify-between px-6 py-3 text-[13px] font-bold text-gray-500 hover:bg-blue-50 hover:text-blue-600 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="flex items-center gap-2">
                                            @if($subchild->icon) <i class="{{ $subchild->icon }} w-4"></i> @endif
                                            {{ $subchild->name }}
                                        </span>
                                        @if($subchild->children->isNotEmpty())
                                        <i class="fas fa-chevron-right text-[10px]"></i>
                                        @endif
                                    </a>

                                    {{-- Dropdown L4 Desktop --}}
                                    @if($subchild->children->isNotEmpty())
                                    <div
                                        class="absolute left-full top-0 w-64 bg-white shadow-2xl opacity-0 invisible group-hover/last:opacity-100 group-hover/last:visible transition-all duration-300 py-2">
                                        @foreach($subchild->children as $lastchild)
                                        <a href="{{ $lastchild->url ?? '#' }}"
                                            class="block px-6 py-2 text-[11px] font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 border-l-4 border-transparent hover:border-blue-500 italic">
                                            <i class="{{ $lastchild->icon ?? 'fas fa-link' }} mr-2 text-[9px]"></i>
                                            {{ $lastchild->name }}
                                        </a>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </li>
                @endforeach
            </ul>

            {{-- Bagian Auth Desktop --}}
            <div class="flex items-center gap-4 ml-8">
                @auth
                {{-- Tombol Logout untuk User yang sudah Login --}}
                <div class="flex items-center gap-3 bg-slate-50 px-4 py-2 rounded-full border border-slate-100">
                    <span class="text-[11px] font-bold text-gray-600 uppercase tracking-tight">
                        {{ auth()->user()->name }}
                    </span>
                    <div class="h-4 w-px bg-slate-200"></div>
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center m-0">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-2 px-3 py-1.5 text-red-500 hover:bg-red-50 rounded-xl transition-all duration-300 group"
                            title="Keluar dari Sistem">

                            <i
                                class="fas fa-power-off text-sm group-hover:rotate-12 transition-transform duration-300"></i>

                            <span class="text-[10px] font-black uppercase tracking-widest leading-none">
                                Keluar
                            </span>
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- 3. FULL SCREEN MOBILE MENU (MODAL) --}}
    <template x-teleport="body">
        <div x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-[-20px]" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            class="fixed inset-0 w-full h-full bg-white z-[10000] overflow-y-auto lg:hidden">

            {{-- Header Modal --}}
            <div class="sticky top-0 bg-blue-950 text-white p-4 flex justify-between items-center shadow-xl z-50">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-500 rounded-lg shadow-lg">
                        <i class="fas fa-map-marked-alt text-white text-sm"></i>
                    </div>
                    <span class="font-black italic uppercase text-sm tracking-widest text-blue-400">Desa Camplong
                        II</span>
                </div>
                <button @click="mobileMenuOpen = false"
                    class="w-10 h-10 flex items-center justify-center rounded-full bg-white/10">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            {{-- Daftar Menu --}}
            <div class="p-4 space-y-3" x-data="{ activeL1: null, activeL2: null, activeL3: null }">
                @foreach($public_menus as $menu)
                <div class="mb-2">
                    {{-- Level 1: Menggunakan Flex agar Link dan Panah terpisah --}}
                    <div class="flex items-center bg-blue-600 text-white rounded-xl shadow-md overflow-hidden">
                        <a href="{{ $menu->url ?? '#' }}"
                            class="flex-1 px-5 py-4 font-black italic uppercase tracking-tight text-sm">
                            {{ $menu->name }}
                        </a>
                        @if($menu->children->isNotEmpty())
                        <div @click="activeL1 === {{ $menu->id }} ? activeL1 = null : activeL1 = {{ $menu->id }}"
                            class="px-5 py-4 border-l border-blue-500 bg-blue-700/50 cursor-pointer">
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300"
                                :class="activeL1 === {{ $menu->id }} ? 'rotate-180 text-blue-400' : ''"></i>
                        </div>
                        @endif
                    </div>

                    {{-- Level 2 --}}
                    @if($menu->children->isNotEmpty())
                    <div x-show="activeL1 === {{ $menu->id }}" x-collapse x-cloak class="ml-4 mt-2 space-y-1">
                        @foreach($menu->children as $child)
                        <div class="border-l-2 border-blue-400/30 pl-4 py-1">
                            <div class="flex items-center justify-between">
                                <a href="{{ $child->url ?? '#' }}"
                                    class="flex-1 py-2 flex items-center gap-2 font-extrabold text-blue-600 text-sm">
                                    @if($child->icon) <i class="{{ $child->icon }} w-5 text-center text-blue-500"></i>
                                    @endif
                                    {{ $child->name }}
                                </a>
                                @if($child->children->isNotEmpty())
                                <div @click="activeL2 === {{ $child->id }} ? activeL2 = null : activeL2 = {{ $child->id }}"
                                    class="p-2 cursor-pointer">
                                    <i class="fas fa-plus text-[10px] transition-transform"
                                        :class="activeL2 === {{ $child->id }} ? 'rotate-45 text-blue-500' : ''"></i>
                                </div>
                                @endif
                            </div>

                            {{-- Level 3 --}}
                            @if($child->children->isNotEmpty())
                            <div x-show="activeL2 === {{ $child->id }}" x-collapse x-cloak class="ml-4 space-y-1">
                                @foreach($child->children as $subchild)
                                <div class="border-l border-gray-300 pl-4 py-1">
                                    <div class="flex items-center justify-between">
                                        <a href="{{ $subchild->url ?? '#' }}"
                                            class="flex-1 py-1 text-xs font-bold text-gray-700 flex items-center gap-2">
                                            @if($subchild->icon) <i class="{{ $subchild->icon }} w-4 text-blue-500"></i>
                                            @endif
                                            {{ $subchild->name }}
                                        </a>
                                        @if($subchild->children->isNotEmpty())
                                        <div @click="activeL3 === {{ $subchild->id }} ? activeL3 = null : activeL3 = {{ $subchild->id }}"
                                            class="p-2 cursor-pointer">
                                            <i class="fas fa-caret-down text-[10px]"
                                                :class="activeL3 === {{ $subchild->id }} ? 'rotate-180' : ''"></i>
                                        </div>
                                        @endif
                                    </div>

                                    {{-- Level 4 (Paling Akhir) --}}
                                    @if($subchild->children->isNotEmpty())
                                    <div x-show="activeL3 === {{ $subchild->id }}" x-collapse x-cloak
                                        class="ml-4 mt-1 bg-gray-50 rounded-lg p-2 space-y-1 shadow-inner">
                                        @foreach($subchild->children as $lastchild)
                                        <a href="{{ $lastchild->url ?? '#' }}"
                                            class="text-[11px] font-semibold text-gray-500 flex items-center gap-2 py-2 border-b border-gray-100 last:border-0 italic hover:text-blue-500">
                                            @if($lastchild->icon) <i class="{{ $lastchild->icon }} text-[9px]"></i>
                                            @else - @endif
                                            {{ $lastchild->name }}
                                        </a>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
                {{-- Auth Section Mobile --}}
                <div class="mt-8 pt-6 border-t border-gray-100">
                    @auth
                    <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div
                                class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Akun Aktif</p>
                                <p class="text-sm font-black text-slate-800">{{ auth()->user()->name }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full py-4 bg-red-600 text-white rounded-xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-red-200 active:scale-95 transition-all">
                                <i class="fas fa-sign-out-alt mr-2"></i> KELUAR APLIKASI
                            </button>
                        </form>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </template>
</nav>