<nav class="fixed top-0 left-0 w-full z-40"
    x-data="{
        mobileMenuOpen: false,
        loggingOut: false,
        scrolled: false
    }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 16 }, { passive: true })"
    @keydown.escape.window="mobileMenuOpen = false"
    @open-mobile-menu.window="mobileMenuOpen = true">

    {{-- Overlay Logout --}}
    <template x-teleport="body">
        <div x-show="loggingOut" x-cloak
            class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-900/70 backdrop-blur-xs">
            <div class="bg-white px-6 py-5 rounded-2xl border border-slate-200 shadow-lg flex items-center gap-3">
                <div class="w-5 h-5 border-2 border-slate-200 border-t-blue-700 rounded-full animate-spin" aria-hidden="true"></div>
                <p class="text-sm font-semibold text-slate-800">Mengakhiri sesi...</p>
            </div>
        </div>
    </template>

    {{-- Mobile Top Bar --}}
    <div class="lg:hidden bg-civic-navy text-white border-b border-slate-800">
        <div class="px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                    @click="mobileMenuOpen = true"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-label="Buka menu navigasi"
                    class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/15 transition-colors shrink-0">
                    <i class="fas fa-bars text-base" aria-hidden="true"></i>
                </button>
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('img/logo/logo.png') }}" width="32" height="36" class="h-8 w-auto object-contain shrink-0" alt="Logo Desa Camplong II">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white truncate leading-tight">Desa Camplong II</p>
                        <p class="text-[11px] text-slate-300 truncate leading-tight">Kab. Kupang, NTT</p>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <x-notification-menu variant="mobile" />
                    <form method="POST" action="{{ route('logout') }}" @submit="loggingOut = true">
                        @csrf
                        <button type="submit" aria-label="Keluar dari akun"
                            class="w-11 h-11 flex items-center justify-center rounded-xl bg-rose-500/20 text-rose-200 hover:bg-rose-600 hover:text-white transition-colors">
                            <i class="fas fa-power-off text-sm" aria-hidden="true"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-700 transition-colors">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Desktop Navbar (Satu-satunya elemen glassmorphism, sesuai R-10) --}}
    <div class="hidden lg:block bg-white/90 backdrop-blur-md border-b border-slate-200 transition-shadow duration-200"
        :class="scrolled ? 'shadow-md' : 'shadow-none'">
        <div class="civic-container h-[72px] flex items-center justify-between gap-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('img/logo/logo.png') }}" width="36" height="42" class="h-10 w-auto object-contain" alt="Logo Desa Camplong II">
                <div class="border-l border-slate-200 pl-3">
                    <span class="block text-sm font-bold text-slate-900 leading-tight">Desa Camplong II</span>
                    <span class="block text-[11px] font-medium text-slate-500 leading-tight">Kec. Fatuleu, Kab. Kupang</span>
                </div>
            </a>

            <ul class="flex items-center gap-1">
                @foreach($public_menus as $menu)
                    <li class="relative group">
                        @if($menu->children->isNotEmpty())
                            <a href="{{ $menu->url && $menu->url !== '#' ? $menu->url : route('beranda') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-blue-700 hover:bg-slate-100/80 transition-colors">
                                <span>{{ $menu->name }}</span>
                                <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform group-hover:rotate-180" aria-hidden="true"></i>
                            </a>

                            <div class="absolute left-0 top-full pt-1.5 w-60 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all duration-150 z-50">
                                <div class="bg-white rounded-xl border border-slate-200 shadow-lg py-1.5">
                                    @foreach($menu->children as $child)
                                        <div class="relative group/sub">
                                            <a href="{{ $child->url ?? '#' }}"
                                                class="flex items-center justify-between px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700 transition-colors">
                                                <span class="flex items-center gap-2.5">
                                                    @if($child->icon)
                                                        <i class="{{ $child->icon }} w-4 text-center text-slate-400" aria-hidden="true"></i>
                                                    @endif
                                                    <span>{{ $child->name }}</span>
                                                </span>
                                                @if($child->children->isNotEmpty())
                                                    <i class="fas fa-chevron-right text-[10px] text-slate-400" aria-hidden="true"></i>
                                                @endif
                                            </a>

                                            @if($child->children->isNotEmpty())
                                                <div class="absolute left-full top-0 pl-1.5 w-60 opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible group-focus-within/sub:opacity-100 group-focus-within/sub:visible transition-all duration-150">
                                                    <div class="bg-white rounded-xl border border-slate-200 shadow-lg py-1.5">
                                                        @foreach($child->children as $subchild)
                                                            <div class="relative group/last">
                                                                <a href="{{ $subchild->url ?? '#' }}"
                                                                    class="flex items-center justify-between px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700 transition-colors">
                                                                    <span class="flex items-center gap-2">
                                                                        @if($subchild->icon)
                                                                            <i class="{{ $subchild->icon }} w-4 text-center text-slate-400" aria-hidden="true"></i>
                                                                        @endif
                                                                        <span>{{ $subchild->name }}</span>
                                                                    </span>
                                                                    @if($subchild->children->isNotEmpty())
                                                                        <i class="fas fa-chevron-right text-[10px] text-slate-400" aria-hidden="true"></i>
                                                                    @endif
                                                                </a>

                                                                @if($subchild->children->isNotEmpty())
                                                                    <div class="absolute left-full top-0 pl-1.5 w-56 opacity-0 invisible group-hover/last:opacity-100 group-hover/last:visible transition-all duration-150">
                                                                        <div class="bg-white rounded-xl border border-slate-200 shadow-lg py-1.5">
                                                                            @foreach($subchild->children as $lastchild)
                                                                                <a href="{{ $lastchild->url ?? '#' }}"
                                                                                    class="block px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-700">
                                                                                    {{ $lastchild->name }}
                                                                                </a>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $menu->url ?? route('beranda') }}"
                                class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-blue-700 hover:bg-slate-100/80 transition-colors">
                                {{ $menu->name }}
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    <x-notification-menu variant="desktop" />

                    <div x-data="{ openProfile: false }" class="relative" @keydown.escape.window="openProfile = false">
                        <button type="button"
                            @click="openProfile = !openProfile"
                            @click.outside="openProfile = false"
                            :aria-expanded="openProfile.toString()"
                            aria-label="Menu akun pengguna"
                            class="inline-flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50 transition-colors">
                            <span class="w-6 h-6 rounded-lg bg-civic-navy text-white flex items-center justify-center text-[11px] font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400" aria-hidden="true"></i>
                        </button>

                        <div x-show="openProfile" x-cloak
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-2 w-52 bg-white rounded-xl border border-slate-200 shadow-lg overflow-hidden z-50 py-1.5">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-[11px] text-slate-500">Masuk sebagai</p>
                                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            </div>

                            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-700">
                                    <i class="fas fa-gauge w-4 text-slate-400" aria-hidden="true"></i>
                                    <span>Panel Admin</span>
                                </a>
                            @elseif(Auth::user()->role === 'warga')
                                <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-700">
                                    <i class="fas fa-file-alt w-4 text-slate-400" aria-hidden="true"></i>
                                    <span>Layanan Saya</span>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="m-0 border-t border-slate-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 text-left">
                                    <i class="fas fa-power-off w-4" aria-hidden="true"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('layanan.daftar') }}" class="civic-btn-secondary text-xs py-2 px-3.5">
                        Layanan Surat
                    </a>
                    <a href="{{ route('login') }}" class="civic-btn-primary text-xs py-2 px-4">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <template x-teleport="body">
        <div x-show="mobileMenuOpen" x-cloak
            role="dialog" aria-modal="true" aria-label="Menu navigasi mobile"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            class="fixed inset-0 w-full h-full bg-white z-50 overflow-y-auto lg:hidden">

            <div class="sticky top-0 bg-civic-navy text-white px-4 h-16 flex items-center justify-between border-b border-slate-800 z-10">
                <span class="text-sm font-bold text-white">Menu Navigasi</span>
                <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup menu navigasi"
                    class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20">
                    <i class="fas fa-times text-lg" aria-hidden="true"></i>
                </button>
            </div>

            <div class="p-4 space-y-2.5" x-data="{ activeL1: null, activeL2: null, activeL3: null }">
                @foreach($public_menus as $menu)
                    <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                        <div class="flex items-stretch">
                            <a href="{{ $menu->url ?? route('beranda') }}"
                                class="flex-1 px-4 py-3.5 text-sm font-bold text-slate-900 hover:bg-slate-50">
                                {{ $menu->name }}
                            </a>
                            @if($menu->children->isNotEmpty())
                                <button type="button"
                                    @click="activeL1 === {{ $menu->id }} ? activeL1 = null : activeL1 = {{ $menu->id }}"
                                    :aria-expanded="(activeL1 === {{ $menu->id }}).toString()"
                                    aria-label="Tampilkan submenu {{ $menu->name }}"
                                    class="w-12 flex items-center justify-center border-l border-slate-200 bg-slate-50 text-slate-600">
                                    <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                                        :class="activeL1 === {{ $menu->id }} ? 'rotate-180 text-blue-700' : ''" aria-hidden="true"></i>
                                </button>
                            @endif
                        </div>

                        @if($menu->children->isNotEmpty())
                            <div x-show="activeL1 === {{ $menu->id }}" x-collapse x-cloak class="border-t border-slate-100 bg-slate-50/70 px-3 py-2 space-y-1">
                                @foreach($menu->children as $child)
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <a href="{{ $child->url ?? '#' }}"
                                                class="flex-1 py-2.5 px-2 text-sm font-semibold text-slate-800 hover:text-blue-700 flex items-center gap-2">
                                                @if($child->icon)
                                                    <i class="{{ $child->icon }} w-4 text-center text-slate-400" aria-hidden="true"></i>
                                                @endif
                                                <span>{{ $child->name }}</span>
                                            </a>
                                            @if($child->children->isNotEmpty())
                                                <button type="button"
                                                    @click="activeL2 === {{ $child->id }} ? activeL2 = null : activeL2 = {{ $child->id }}"
                                                    aria-label="Tampilkan submenu {{ $child->name }}"
                                                    class="w-10 h-10 flex items-center justify-center text-slate-500">
                                                    <i class="fas fa-plus text-xs transition-transform"
                                                        :class="activeL2 === {{ $child->id }} ? 'rotate-45 text-blue-700' : ''" aria-hidden="true"></i>
                                                </button>
                                            @endif
                                        </div>

                                        @if($child->children->isNotEmpty())
                                            <div x-show="activeL2 === {{ $child->id }}" x-collapse x-cloak class="ml-3 pl-3 border-l border-slate-200 space-y-1 pb-1">
                                                @foreach($child->children as $subchild)
                                                    <div>
                                                        <div class="flex items-center justify-between">
                                                            <a href="{{ $subchild->url ?? '#' }}"
                                                                class="flex-1 py-2 text-xs font-semibold text-slate-700 hover:text-blue-700">
                                                                {{ $subchild->name }}
                                                            </a>
                                                            @if($subchild->children->isNotEmpty())
                                                                <button type="button"
                                                                    @click="activeL3 === {{ $subchild->id }} ? activeL3 = null : activeL3 = {{ $subchild->id }}"
                                                                    aria-label="Tampilkan submenu {{ $subchild->name }}"
                                                                    class="w-9 h-9 flex items-center justify-center text-slate-400">
                                                                    <i class="fas fa-chevron-down text-[10px]"
                                                                        :class="activeL3 === {{ $subchild->id }} ? 'rotate-180' : ''" aria-hidden="true"></i>
                                                                </button>
                                                            @endif
                                                        </div>

                                                        @if($subchild->children->isNotEmpty())
                                                            <div x-show="activeL3 === {{ $subchild->id }}" x-collapse x-cloak class="ml-2 pl-3 border-l border-slate-200 space-y-1">
                                                                @foreach($subchild->children as $lastchild)
                                                                    <a href="{{ $lastchild->url ?? '#' }}"
                                                                        class="block py-1.5 text-xs text-slate-600 hover:text-blue-700">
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

                <div class="pt-4 border-t border-slate-200">
                    @auth
                        <div class="civic-card p-4 space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-civic-navy text-white flex items-center justify-center font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs text-slate-500">Akun aktif</p>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                @if(Auth::user()->role === 'warga')
                                    <a href="{{ route('pengajuan.index') }}" class="civic-btn-secondary text-xs py-2.5">Layanan Saya</a>
                                @else
                                    <a href="{{ route('admin.dashboard') }}" class="civic-btn-secondary text-xs py-2.5">Panel Admin</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" @submit="loggingOut = true">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl bg-rose-600 px-3 py-2.5 text-xs font-semibold text-white hover:bg-rose-700">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('layanan.daftar') }}" class="civic-btn-secondary text-xs py-3">Layanan Surat</a>
                            <a href="{{ route('login') }}" class="civic-btn-primary text-xs py-3">Masuk Warga</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </template>
</nav>
