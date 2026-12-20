<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Resmi Pemerintah Desa Camplong II')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=JetBrains+Mono:wght@500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <script>
        if (window.matchMedia && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('civic-motion');
            setTimeout(function () {
                if (!window.__civicMotionReady) {
                    document.documentElement.classList.remove('civic-motion');
                }
            }, 1500);
        }
    </script>

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.9/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
</head>

<body class="desa-public bg-white text-desa-ink min-h-screen flex flex-col">
    <div id="desa-scroll-progress" class="desa-scroll-progress" aria-hidden="true"></div>

    @include('partials.navbar')

    @if (View::hasSection('no-hero'))
        <div class="h-14 lg:h-[72px] w-full shrink-0" aria-hidden="true"></div>
    @else
        @include('partials.hero-header')
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <script defer src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Swal === 'undefined') return;

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonColor: '#0c4d56',
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#0c4d56',
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Periksa Input Anda',
                    html: `<ul class="text-left text-sm text-rose-700 space-y-1">@foreach($errors->all() as $error)<li>{{ e($error) }}</li>@endforeach</ul>`,
                    confirmButtonColor: '#0c4d56',
                });
            @endif

            document.querySelectorAll('form[enctype="multipart/form-data"], form[data-loading]').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    if (e.defaultPrevented) return;
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading(),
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
