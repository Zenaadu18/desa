<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Desa Camplong II</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=JetBrains+Mono:wght@500;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <script defer src="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.9/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
</head>

<body class="h-full overflow-hidden bg-slate-50 text-slate-900">
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 z-40 hidden lg:hidden"></div>

    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 w-68 bg-civic-navy text-slate-200 shrink-0 flex flex-col border-r border-slate-800 z-50 -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
            <div class="px-5 h-16 flex items-center justify-between border-b border-slate-800 shrink-0">
                <a href="{{ route('beranda') }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('img/logo/logo.png') }}" width="28" height="34" class="h-8 w-auto object-contain shrink-0" alt="Logo Desa Camplong II">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white truncate leading-tight">Desa Camplong II</p>
                        <p class="text-[11px] text-slate-400 truncate leading-tight">Panel Administrasi</p>
                    </div>
                </a>
                <button type="button" onclick="toggleSidebar()" aria-label="Tutup sidebar"
                    class="lg:hidden w-9 h-9 flex items-center justify-center rounded-lg text-slate-400 hover:bg-white/10 hover:text-white">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <nav aria-label="Menu Admin" class="flex-1 overflow-y-auto px-3 py-5 space-y-1 custom-scrollbar text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-chart-line w-4 text-center" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>

                <p class="pt-5 pb-1.5 px-3.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Konten Publik</p>

                <a href="{{ route('admin.berita.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.berita.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-newspaper w-4 text-center" aria-hidden="true"></i>
                    <span>Berita</span>
                </a>

                <a href="{{ route('admin.galeri.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.galeri.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-images w-4 text-center" aria-hidden="true"></i>
                    <span>Galeri</span>
                </a>

                <a href="{{ route('admin.peraturan.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.peraturan.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-gavel w-4 text-center" aria-hidden="true"></i>
                    <span>Produk Hukum</span>
                </a>

                <p class="pt-5 pb-1.5 px-3.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pelayanan Warga</p>

                <a href="{{ route('admin.pengajuan.index') }}"
                    class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.pengajuan.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-file-signature w-4 text-center" aria-hidden="true"></i>
                        <span>Pengajuan Surat</span>
                    </span>
                    @php
                        $unreadAdminPengajuan = Auth::user()->unreadNotifications->where('type', 'App\Notifications\NewPengajuanNotification')->count();
                    @endphp
                    @if($unreadAdminPengajuan > 0)
                        <span class="rounded-md bg-amber-600 px-2 py-0.5 text-[11px] font-bold text-white tabular-nums">{{ $unreadAdminPengajuan }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.pengaduan.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.pengaduan.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-bullhorn w-4 text-center" aria-hidden="true"></i>
                    <span>Pengaduan Warga</span>
                </a>

                <p class="pt-5 pb-1.5 px-3.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Kependudukan</p>

                <a href="{{ route('admin.penduduk.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.penduduk.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-address-book w-4 text-center" aria-hidden="true"></i>
                    <span>Data Penduduk</span>
                </a>

                <a href="{{ route('admin.warga.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.warga.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-users w-4 text-center" aria-hidden="true"></i>
                    <span>Akun Warga</span>
                </a>

                @if(Auth::user()->role === 'super_admin')
                    <p class="pt-5 pb-1.5 px-3.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Institusi</p>

                    <a href="{{ route('admin.pemerintah.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.pemerintah.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fas fa-users-cog w-4 text-center" aria-hidden="true"></i>
                        <span>Pemerintah Desa</span>
                    </a>

                    <a href="{{ route('admin.apbdesa.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.apbdesa.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fas fa-coins w-4 text-center" aria-hidden="true"></i>
                        <span>APBDesa</span>
                    </a>

                    <p class="pt-5 pb-1.5 px-3.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Sistem</p>

                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fas fa-user-shield w-4 text-center" aria-hidden="true"></i>
                        <span>Manajemen Admin</span>
                    </a>

                    <a href="{{ route('admin.menu.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.menu.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fas fa-bars-staggered w-4 text-center" aria-hidden="true"></i>
                        <span>Menu Navigasi</span>
                    </a>

                    <a href="{{ route('admin.pages.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.pages.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fas fa-file-lines w-4 text-center" aria-hidden="true"></i>
                        <span>Halaman Statis</span>
                    </a>

                    <a href="{{ route('admin.hero-banners.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.hero-banners.*') ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <i class="fas fa-panorama w-4 text-center" aria-hidden="true"></i>
                        <span>Hero Beranda</span>
                    </a>
                @endif
            </nav>

            <div class="p-3 border-t border-slate-800 shrink-0">
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-rose-600/15 text-rose-300 hover:bg-rose-600 hover:text-white text-xs font-semibold transition-colors">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="sidebarToggleBtn" onclick="toggleSidebar()"
                        aria-label="Buka menu admin" aria-expanded="false"
                        class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100">
                        <i class="fas fa-bars" aria-hidden="true"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">
                        @yield('title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="hidden sm:block text-right pr-3 border-r border-slate-200">
                        <p class="text-xs font-bold text-slate-900 leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] font-medium text-blue-700 capitalize leading-tight">
                            {{ str_replace('_', ' ', Auth::user()->role) }}
                        </p>
                    </div>

                    <x-notification-menu variant="admin" />

                    @if(Auth::user()->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" width="38" height="38" alt="Foto {{ Auth::user()->name }}"
                            class="w-9 h-9 rounded-xl border border-slate-200 object-cover shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-xl bg-civic-navy text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-50 custom-scrollbar">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>

                <footer class="max-w-7xl mx-auto mt-12 pt-6 border-t border-slate-200 text-xs text-slate-500">
                    &copy; {{ date('Y') }} Pemerintah Desa Camplong II
                </footer>
            </main>
        </div>
    </div>

    <script defer src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const btn = document.getElementById('sidebarToggleBtn');
            const isClosed = sidebar.classList.contains('-translate-x-full');

            sidebar.classList.toggle('-translate-x-full', !isClosed);
            overlay.classList.toggle('hidden', !isClosed);
            if (btn) btn.setAttribute('aria-expanded', isClosed ? 'true' : 'false');
            document.body.style.overflow = isClosed ? 'hidden' : 'auto';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                    toggleSidebar();
                }
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                document.getElementById('sidebarOverlay')?.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (document.querySelector('#editor') && typeof ClassicEditor !== 'undefined') {
                ClassicEditor.create(document.querySelector('#editor')).catch(console.error);
            }

            if (typeof Swal === 'undefined') return;

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true,
                    position: 'top-end',
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Aksi Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#0b1f3a',
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Valid',
                    html: `<ul class="text-left text-sm text-slate-700 space-y-1">@foreach($errors->all() as $error)<li>• {{ e($error) }}</li>@endforeach</ul>`,
                    confirmButtonColor: '#0b1f3a',
                });
            @endif

            document.querySelectorAll('form[onsubmit*="confirm"]').forEach((form) => {
                const onsubmitAttr = form.getAttribute('onsubmit') || '';
                const match = onsubmitAttr.match(/confirm\(['"](.*?)['"]\)/);
                const confirmMessage = match ? match[1] : 'Apakah Anda yakin ingin melanjutkan aksi ini?';
                form.removeAttribute('onsubmit');

                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi',
                        text: confirmMessage,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#be123c',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Lanjutkan',
                        cancelButtonText: 'Batal',
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        });
    </script>

    @stack('scripts')
    @include('components.preview-modal')
    @include('partials.firebase-init')
</body>

</html>
