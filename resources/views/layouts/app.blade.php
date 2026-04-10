<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Camplong II</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="preload" href="/css/style.css" as="style" onload="this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="/css/style.css">
    </noscript>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Tip: Tambahkan smooth scroll agar UX lebih futuristik */
        html {
            scroll-behavior: smooth;
        }

        html,
        body {
            max-width: 100%;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        @keyframes marquee {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .animate-marquee {
            display: inline-block;
            white-space: nowrap;
            animation: marquee 30s linear infinite;
        }

        /* Pause saat kursor diarahkan ke teks */
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        .clip-path-arrow {
            clip-path: polygon(0 0, 0% 100%, 100% 50%);
        }

        /* Custom Styling untuk Swiper */
        .swiper-pagination-bullet-active {
            background: #1e3a8a !important;
            /* Blue-900 */
            width: 24px !important;
            border-radius: 5px !important;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #1e3a8a !important;
            background: white;
            width: 40px !important;
            height: 40px !important;
            border-radius: 50%;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 18px !important;
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-gray-50">

    @include('partials.navbar')
    <div class="h-[68px] w-full"></div> {{-- spacer navbar --}}
    @if (!View::hasSection('no-hero'))
    @include('partials.hero-header')
    @endif


    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>