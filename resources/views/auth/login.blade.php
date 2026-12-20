<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Portal Desa Camplong II</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css" crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="desa-public min-h-full bg-desa-50 flex items-center justify-center p-4 sm:p-6" x-data="{ isLoading: false, showPass: false }">
    <div x-show="isLoading" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-desa-950/65 backdrop-blur-xs">
        <div class="bg-white px-6 py-5 rounded-2xl border border-desa-line shadow-lg flex items-center gap-3">
            <div class="w-5 h-5 border-2 border-desa-100 border-t-desa-700 rounded-full animate-spin" aria-hidden="true"></div>
            <p class="text-sm font-semibold text-desa-950">Memverifikasi akun...</p>
        </div>
    </div>

    <main class="w-full max-w-md">
        <div class="text-center mb-7">
            <img src="{{ asset('img/logo/logo.png') }}" width="56" height="64" class="h-14 w-auto mx-auto mb-3" alt="Logo Desa Camplong II">
            <h1 class="font-display text-2xl font-extrabold text-desa-950 tracking-tight">Portal Layanan Desa</h1>
            <p class="text-sm text-desa-muted mt-1">Desa Camplong II, Kecamatan Fatuleu</p>
        </div>

        <div class="civic-card p-6 sm:p-8">
            <form action="{{ route('login') }}" method="POST" @submit="isLoading = true" class="space-y-5">
                @csrf

                <div>
                    <label for="login-input" class="civic-label">NIK / Username / Email</label>
                    <input type="text" name="login" id="login-input" required
                        autocomplete="username"
                        value="{{ old('login') }}"
                        class="civic-input"
                        placeholder="Masukkan NIK (16 digit) atau email">
                </div>

                <div>
                    <label for="password" class="civic-label">Password</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" id="password" required
                            autocomplete="current-password"
                            class="civic-input pr-11"
                            placeholder="Masukkan password">
                        <button type="button" @click="showPass = !showPass"
                            :aria-label="showPass ? 'Sembunyikan password' : 'Lihat password'"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-200/60 transition-colors">
                            <i class="fa-solid text-sm" :class="showPass ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs font-medium text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="space-y-2.5 pt-1">
                    <button type="submit" class="civic-btn-primary w-full py-3">
                        <span>Masuk ke Portal</span>
                        <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                    </button>

                    <a href="{{ url('/') }}" class="civic-btn-secondary w-full py-3">
                        <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </form>
        </div>

        <p class="text-center mt-6 text-xs text-slate-500">
            &copy; {{ date('Y') }} Pemerintah Desa Camplong II
        </p>
    </main>
</body>

</html>
