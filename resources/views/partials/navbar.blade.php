@php
    $solidNav = View::hasSection('no-hero');
@endphp

<header class="fixed top-0 left-0 w-full z-40 desa-header {{ $solidNav ? 'bg-desa-900 shadow-md' : '' }}"
    x-data="{
        mobileMenuOpen: false,
        loggingOut: false,
        scrolled: {{ $solidNav ? 'true' : 'false' }},
        solid: {{ $solidNav ? 'true' : 'false' }}
    }"
    x-init="if (!solid) { const sync = () => { scrolled = window.scrollY > 36 }; sync(); window.addEventListener('scroll', sync, { passive: true }); }"
    :class="scrolled ? 'is-scrolled bg-desa-900/95 backdrop-blur-md shadow-lg' : 'bg-transparent'"
    @keydown.escape.window="mobileMenuOpen = false"
    @open-mobile-menu.window="mobileMenuOpen = true">

    {{-- Overlay Logout --}}
    <template x-teleport="body">
        <div x-show="loggingOut" x-cloak
            class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-desa-950/75 backdrop-blur-xs">
            <div class="bg-white px-6 py-5 rounded-2xl border border-desa-line shadow-lg flex items-center gap-3">
                <div class="w-5 h-5 border-2 border-desa-100 border-t-desa-700 rounded-full animate-spin" aria-hidden="true"></div>
                <p class="text-sm font-semibold text-desa-950">Mengakhiri sesi...</p>
            </div>
        </div>
    </template>

    {{-- Mobile Top Bar --}}
    <div class="lg:hidden text-white" :class="scrolled ? 'border-b border-white/10' : ''">
        <div class="px-4 h-14 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button"
                    @click="mobileMenuOpen = true"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-label="Buka menu navigasi"
                    class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 border border-white/15 hover:bg-white/20 transition-colors shrink-0">
                    <i class="fas fa-bars text-base" aria-hidden="true"></i>
                </button>
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('img/logo/logo.png') }}" width="30" height="34" class="h-8 w-auto object-contain shrink-0" alt="Logo Desa Camplong II">
                    <div class="min-w-0">
                        <p class="font-display text-xs font-bold text-white truncate leading-tight">Desa Camplong II</p>
                        <p class="text-[10.5px] text-desa-200 truncate leading-tight">Fatuleu, Kab. Kupang</p>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <x-notification-menu variant="mobile" />
                    <form method="POST" action="{{ route('logout') }}" @submit="loggingOut = true">
                        @csrf
                        <button type="submit" aria-label="Keluar dari akun"
                            class="w-11 h-11 flex items-center justify-center rounded-xl bg-rose-500/20 text-rose-100 hover:bg-rose-600 hover:text-white transition-colors">
                            <i class="fas fa-power-off text-sm" aria-hidden="true"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-desa-400 px-3.5 py-2 text-xs font-bold text-desa-950 hover:bg-desa-200 transition-colors min-h-[38px]">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Desktop Floating Topbar --}}
    <div class="hidden lg:block transition-colors duration-200" :class="scrolled ? 'border-b border-white/10' : ''">
        <div class="civic-container h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 shrink-0 text-white">
                <img src="{{ asset('img/logo/logo.png') }}" width="30" height="34" class="h-8 w-auto object-contain" alt="Logo Desa Camplong II">
                <div class="leading-tight">
                    <span class="block font-display text-xs font-bold text-white whitespace-nowrap desa-nav-link">Desa Camplong II</span>
                    <span class="block text-[10.5px] text-white/85 whitespace-nowrap desa-nav-link">Fatuleu, Kab. Kupang</span>
                </div>
            </a>

            <nav aria-label="Navigasi utama">
                <ul class="flex items-center gap-0.5">
                    @foreach($public_menus as $menu)
                        <li class="relative civic-nav-item">
                            @if($menu->children->isNotEmpty())
                                <a href="{{ $menu->url && $menu->url !== '#' ? $menu->url : route('beranda') }}"
                                    class="civic-nav-trigger desa-nav-link inline-flex items-center gap-1 px-2.5 py-2 rounded-lg font-display text-[11px] font-semibold uppercase tracking-wide text-white hover:bg-white/15 whitespace-nowrap">
                                    <span>{{ $menu->name }}</span>
                                    <i class="fas fa-chevron-down text-[9px] text-desa-200 civic-nav-chevron" aria-hidden="true"></i>
                                </a>

                                <div class="civic-nav-dropdown absolute left-0 top-full pt-2 w-64 z-50">
                                    <div class="bg-white rounded-xl border border-desa-line shadow-xl py-1.5">
                                        @foreach($menu->children as $child)
                                            <div class="relative civic-nav-subitem">
                                                <a href="{{ $child->url ?? '#' }}"
                                                    class="civic-nav-link flex items-center justify-between px-4 py-2 text-[13px] font-medium text-desa-body hover:bg-desa-50 hover:text-desa-700">
                                                    <span class="flex items-center gap-2.5">
                                                        @if($child->icon)
                                                            <i class="{{ $child->icon }} w-4 text-center text-desa-400" aria-hidden="true"></i>
                                                        @endif
                                                        <span>{{ $child->name }}</span>
                                                    </span>
                                                    @if($child->children->isNotEmpty())
                                                        <i class="fas fa-chevron-right text-[10px] text-desa-400" aria-hidden="true"></i>
                                                    @endif
                                                </a>

                                                @if($child->children->isNotEmpty())
                                                    <div class="civic-nav-submenu absolute left-full top-0 pl-2 w-60 z-50">
                                                        <div class="bg-white rounded-xl border border-desa-line shadow-xl py-1.5">
                                                            @foreach($child->children as $subchild)
                                                                <a href="{{ $subchild->url ?? '#' }}"
                                                                    class="civic-nav-link flex items-center gap-2 px-4 py-2 text-xs font-medium text-desa-body hover:bg-desa-50 hover:text-desa-700">
                                                                    @if($subchild->icon)
                                                                        <i class="{{ $subchild->icon }} w-4 text-center text-desa-400" aria-hidden="true"></i>
                                                                    @endif
                                                                    <span>{{ $subchild->name }}</span>
                                                                </a>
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
                                    class="civic-nav-trigger desa-nav-link inline-flex items-center px-2.5 py-2 rounded-lg font-display text-[11px] font-semibold uppercase tracking-wide text-white hover:bg-white/15 whitespace-nowrap">
                                    {{ $menu->name }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <x-notification-menu variant="desktop" />

                    <div x-data="{ openProfile: false }" class="relative" @keydown.escape.window="openProfile = false">
                        <button type="button"
                            @click="openProfile = !openProfile"
                            @click.outside="openProfile = false"
                            :aria-expanded="openProfile.toString()"
                            aria-label="Menu akun pengguna"
                            class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/25 transition-colors">
                            <span class="w-6 h-6 rounded-full bg-desa-400 text-desa-950 flex items-center justify-center text-[11px] font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-[9px] text-white/80" aria-hidden="true"></i>
                        </button>

                        <div x-show="openProfile" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-2 w-52 bg-white rounded-xl border border-desa-line shadow-xl overflow-hidden z-50 py-1.5">
                            <div class="px-4 py-2.5 border-b border-desa-100">
                                <p class="text-[11px] text-desa-muted">Masuk sebagai</p>
                                <p class="text-xs font-bold text-desa-950 truncate">{{ auth()->user()->name }}</p>
                            </div>

                            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-desa-body hover:bg-desa-50 hover:text-desa-700">
                                    <i class="fas fa-gauge w-4 text-desa-400" aria-hidden="true"></i>
                                    <span>Panel Admin</span>
                                </a>
                            @elseif(Auth::user()->role === 'warga')
                                <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-desa-body hover:bg-desa-50 hover:text-desa-700">
                                    <i class="fas fa-file-alt w-4 text-desa-400" aria-hidden="true"></i>
                                    <span>Layanan Saya</span>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="m-0 border-t border-desa-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-desa-danger hover:bg-rose-50 text-left">
                                    <i class="fas fa-power-off w-4" aria-hidden="true"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-desa-400 px-4 py-2 font-display text-[11px] font-bold uppercase tracking-wide text-desa-950 hover:bg-desa-200 transition-colors min-h-[38px]">
                        <i class="fas fa-sign-in-alt text-[10px]" aria-hidden="true"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <template x-teleport="body">
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi mobile">
            <div x-show="mobileMenuOpen"
                x-transition:enter="transition-opacity ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="mobileMenuOpen = false"
                class="fixed inset-0 bg-desa-950/65 backdrop-blur-xs"></div>

            <div x-show="mobileMenuOpen"
                x-transition:enter="transition-transform ease-[cubic-bezier(0.22,1,0.36,1)] duration-300"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition-transform ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative w-full max-w-sm h-full bg-white shadow-2xl overflow-y-auto will-change-transform">

                <div class="sticky top-0 bg-desa-900 text-white px-4 h-16 flex items-center justify-between border-b border-white/10 z-10">
                    <span class="font-display text-sm font-bold text-white">Menu Desa Camplong II</span>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup menu navigasi"
                        class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20">
                        <i class="fas fa-times text-lg" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="p-4 space-y-2" x-data="{ activeL1: null, activeL2: null }">
                    @foreach($public_menus as $menu)
                        <div class="rounded-xl border border-desa-line overflow-hidden bg-white">
                            <div class="flex items-stretch">
                                <a href="{{ $menu->url && $menu->url !== '#' ? $menu->url : route('beranda') }}"
                                    class="flex-1 px-4 py-3 text-sm font-bold text-desa-950 hover:bg-desa-50">
                                    {{ $menu->name }}
                                </a>
                                @if($menu->children->isNotEmpty())
                                    <button type="button"
                                        @click="activeL1 === {{ $menu->id }} ? activeL1 = null : activeL1 = {{ $menu->id }}"
                                        :aria-expanded="(activeL1 === {{ $menu->id }}).toString()"
                                        aria-label="Tampilkan submenu {{ $menu->name }}"
                                        class="w-12 flex items-center justify-center border-l border-desa-line bg-desa-50 text-desa-800">
                                        <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                                            :class="activeL1 === {{ $menu->id }} ? 'rotate-180 text-desa-700' : ''" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>

                            @if($menu->children->isNotEmpty())
                                <div x-show="activeL1 === {{ $menu->id }}" x-collapse x-cloak class="border-t border-desa-100 bg-desa-50/70 px-3 py-2 space-y-1">
                                    @foreach($menu->children as $child)
                                        <div>
                                            <div class="flex items-center justify-between">
                                                <a href="{{ $child->url ?? '#' }}"
                                                    class="flex-1 py-2 px-2 text-xs font-semibold text-desa-body hover:text-desa-700 flex items-center gap-2">
                                                    @if($child->icon)
                                                        <i class="{{ $child->icon }} w-4 text-center text-desa-400" aria-hidden="true"></i>
                                                    @endif
                                                    <span>{{ $child->name }}</span>
                                                </a>
                                                @if($child->children->isNotEmpty())
                                                    <button type="button"
                                                        @click="activeL2 === {{ $child->id }} ? activeL2 = null : activeL2 = {{ $child->id }}"
                                                        aria-label="Tampilkan submenu {{ $child->name }}"
                                                        class="w-10 h-10 flex items-center justify-center text-desa-muted">
                                                        <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            @if($child->children->isNotEmpty())
                                                <div x-show="activeL2 === {{ $child->id }}" x-collapse x-cloak class="ml-3 pl-3 border-l border-desa-200 space-y-1 pb-1">
                                                    @foreach($child->children as $subchild)
                                                        <a href="{{ $subchild->url ?? '#' }}"
                                                            class="block py-1.5 text-xs text-desa-muted hover:text-desa-700">
                                                            {{ $subchild->name }}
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

                    <div class="pt-4 border-t border-desa-line">
                        @auth
                            <div class="civic-card p-4 space-y-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-desa-800 text-white flex items-center justify-center font-bold">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs text-desa-muted">Akun aktif</p>
                                        <p class="text-sm font-bold text-desa-950 truncate">{{ auth()->user()->name }}</p>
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
                                        <button type="submit" class="w-full rounded-xl bg-desa-danger px-3 py-2.5 text-xs font-semibold text-white hover:bg-rose-800">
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
        </div>
    </template>
</header>
