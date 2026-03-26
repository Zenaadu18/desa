<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - BPAD NTT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }
    </style>
</head>

<body class="h-full overflow-hidden">
    <div class="flex h-screen bg-slate-50">

        <aside class="w-72 bg-slate-900 flex-shrink-0 flex flex-col shadow-2xl z-50">
            <div class="p-6 flex items-center space-x-4 bg-slate-900 border-b border-white/5">
                <div class="rounded-xl shadow-lg shadow-blue-500/20 p-1 bg-white/5 border border-white/10">
                    <img src="{{ asset('img/logo/nttlogo.png') }}" class="w-8 h-10 object-contain" alt="Logo">
                </div>
                <div>
                    <h1 class="text-white font-extrabold text-lg tracking-tighter leading-none">BPAD <span
                            class="text-blue-400">NTT</span></h1>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-1">CMS Administrator</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1 custom-scrollbar">

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="font-semibold text-sm">Dashboard Overview</span>
                </a>

                <div class="pt-6 pb-2 px-4">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Manajemen Konten</p>
                </div>

                <a href="{{ route('admin.berita.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.berita.*') ? 'bg-slate-800 text-white border border-white/5' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.berita.*') ? 'bg-blue-500 text-white' : 'bg-slate-800 group-hover:bg-blue-500/20' }} transition-colors">
                        <i class="fas fa-newspaper w-4 text-[12px]"></i>
                    </div>
                    <span class="font-medium text-sm">Berita Publikasi</span>
                </a>

                <a href="{{ route('admin.galeri.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.galeri.*') ? 'bg-slate-800 text-white border border-white/5' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.galeri.*') ? 'bg-orange-500 text-white' : 'bg-slate-800 group-hover:bg-orange-500/20' }} transition-colors">
                        <i class="fas fa-images w-4 text-[12px]"></i>
                    </div>
                    <span class="font-medium text-sm">Galeri Visual</span>
                </a>

                <a href="{{ route('admin.peraturan.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.peraturan.*') ? 'bg-slate-800 text-white border border-white/5' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.peraturan.*') ? 'bg-green-500 text-white' : 'bg-slate-800 group-hover:bg-green-500/20' }} transition-colors">
                        <i class="fas fa-file-contract w-4 text-[12px]"></i>
                    </div>
                    <span class="font-medium text-sm">Produk Hukum</span>
                </a>

                {{-- MENU KHUSUS SUPER ADMIN --}}
                @if(Auth::user()->role === 'super_admin')
                <div class="pt-8 pb-2 px-4">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Profil & Institusi</p>
                </div>

                <a href="{{ route('admin.struktur') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.struktur') ? 'bg-slate-800 text-slate-200' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <i class="fas fa-sitemap w-5 text-slate-500 group-hover:text-blue-400"></i>
                    <span class="font-medium text-sm">Struktur Organisasi</span>
                </a>

                <a href="{{ route('admin.visi-misi') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.visi-misi') ? 'bg-slate-800 text-slate-200' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <i class="fas fa-bullseye w-5 text-slate-500 group-hover:text-red-400"></i>
                    <span class="font-medium text-sm">Visi & Misi BPAD</span>
                </a>

                <div class="pt-8 pb-2 px-4">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Sistem & Keamanan</p>
                </div>

                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white border border-white/5' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-red-500 text-white' : 'bg-slate-800 group-hover:bg-red-500/20' }} transition-colors">
                        <i class="fas fa-user-shield w-4 text-[12px]"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen Admin</span>
                </a>

                <a href="{{ route('admin.menu.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.menu.*') ? 'bg-slate-800 text-white border border-white/5' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.menu.*') ? 'bg-orange-500 text-white' : 'bg-slate-800 group-hover:bg-orange-500/20' }} transition-colors">
                        <i class="fas fa-bars-staggered w-4 text-[12px]"></i>
                    </div>
                    <span class="font-medium text-sm">Manajemen Menu</span>
                </a>

                <a href="{{ route('admin.pages.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.pages.*') ? 'bg-slate-800 text-white border border-white/5' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                    <div
                        class="p-2 rounded-lg {{ request()->routeIs('admin.pages.*') ? 'bg-indigo-500 text-white' : 'bg-slate-800 group-hover:bg-indigo-500/20' }} transition-colors">
                        <i class="fas fa-file-signature w-4 text-[12px]"></i>
                    </div>
                    <span class="font-medium text-sm">Kelola Isi Halaman</span>
                </a>

                @endif
            </nav>

            <div class="p-4 bg-slate-950/50">
                <a href="{{ route('logout') }}"
                    class="flex items-center justify-center space-x-2 w-full py-3 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white rounded-xl transition-all duration-300 font-bold text-[10px] uppercase tracking-widest group">
                    <i class="fas fa-sign-out-alt group-hover:-translate-x-1 transition-transform"></i>
                    <span>Keluar Sistem</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">

            <header
                class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-4">
                    <div class="h-10 w-1.5 bg-blue-600 rounded-full shadow-sm shadow-blue-600/50"></div>
                    <h2 class="text-xl font-extrabold text-slate-800 tracking-tight uppercase italic">@yield('title',
                        'Overview')</h2>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="hidden md:flex flex-col items-end border-r border-slate-100 pr-6">
                        <span class="text-sm font-black text-slate-900 leading-none lowercase italic">{{
                            Auth::user()->name }}</span>
                        <span
                            class="text-[9px] font-black text-blue-600 uppercase tracking-[0.15em] mt-1.5 bg-blue-50 px-2 py-0.5 rounded-md">
                            {{ str_replace('_', ' ', Auth::user()->role) }}
                        </span>
                    </div>

                    <div class="relative group cursor-pointer">
                        @if(Auth::user()->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Profile"
                            class="w-12 h-12 rounded-2xl shadow-lg border-2 border-white group-hover:border-blue-500 transition-all duration-300 object-cover">
                        @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1e3a8a&color=fff&bold=true"
                            alt="Avatar"
                            class="w-12 h-12 rounded-2xl shadow-lg border-2 border-white group-hover:border-blue-500 transition-all duration-300">
                        @endif
                        <div
                            class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full animate-pulse">
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 bg-slate-50 custom-scrollbar">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>

                <footer class="max-w-7xl mx-auto mt-12 pb-8 flex justify-between items-center text-slate-400">
                    <p class="text-[10px] font-bold uppercase tracking-widest">© 2026 BPAD Provinsi NTT</p>
                    <div class="flex space-x-4 text-xs font-bold">
                        <span class="text-slate-300">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
                    </div>
                </footer>
            </main>
        </div>
    </div>
</body>

</html>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>