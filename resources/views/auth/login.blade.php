<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Website Desa Camplong II</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .role-option input:checked+div {
            border-color: #2563eb;
            background-color: #eff6ff;
        }
        .role-option input:checked+div i {
            color: #2563eb;
        }
        
        /* Animasi halus untuk overlay */
        .loading-overlay {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
    </style>
</head>

<body class="min-h-full flex items-center justify-center p-4 sm:p-6 font-['Plus_Jakarta_Sans']" 
      x-data="{ isLoading: false }">

    <div x-show="isLoading" 
         x-cloak 
         class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-slate-900/60 loading-overlay">
        <div class="bg-white p-8 rounded-[2rem] shadow-2xl flex flex-col items-center">
            <div class="w-12 h-12 border-4 border-blue-100 border-t-blue-600 rounded-full animate-spin"></div>
            <p class="mt-4 font-black text-[10px] uppercase tracking-[0.3em] text-slate-700">Sedang Masuk...</p>
        </div>
    </div>

    <div class="w-full max-w-[400px]"> 
        <div class="text-center mb-6 sm:mb-10">
            <img src="{{ asset('img/logo/logo.png') }}" class="w-12 sm:w-16 mx-auto mb-3" alt="Logo">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tighter">
                Portal <span class="text-blue-600">Layanan</span>
            </h1>
            <p class="text-slate-500 font-bold text-[9px] sm:text-[10px] uppercase tracking-[0.2em] sm:tracking-[0.3em] mt-2 italic">
                Website Desa Camplong II
            </p>
        </div>

        <div class="bg-white p-6 sm:p-10 rounded-[2rem] sm:rounded-[2.5rem] shadow-2xl shadow-slate-200 border border-white">
            <form action="{{ route('login') }}" method="POST" @submit="isLoading = true">
                @csrf

                <div class="mb-6 sm:mb-8">
                    <label class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-4 ml-1 text-center">
                        Masuk Sebagai:
                    </label>
                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <label class="role-option cursor-pointer">
                            <input type="radio" name="role" value="warga" class="hidden" checked onchange="updatePlaceholder(this.value)">
                            <div class="border-2 border-slate-100 rounded-2xl p-3 sm:p-4 text-center transition-all hover:border-blue-200">
                                <i class="fa-solid fa-users text-slate-300 text-lg sm:text-xl mb-1 sm:mb-2 block"></i>
                                <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-600">Warga</span>
                            </div>
                        </label>
                        <label class="role-option cursor-pointer">
                            <input type="radio" name="role" value="admin" class="hidden" onchange="updatePlaceholder(this.value)">
                            <div class="border-2 border-slate-100 rounded-2xl p-3 sm:p-4 text-center transition-all hover:border-blue-200">
                                <i class="fa-solid fa-user-shield text-slate-300 text-lg sm:text-xl mb-1 sm:mb-2 block"></i>
                                <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-slate-600">Admin</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="space-y-4 sm:space-y-6">
                    <div>
                        <label id="label-login" class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-2 ml-1">
                            NIK Warga
                        </label>
                        <input type="text" name="login" id="login-input" required
                            class="w-full bg-slate-50 border-none rounded-xl sm:rounded-2xl px-5 py-3.5 sm:px-6 sm:py-4 text-sm sm:text-base text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all outline-none"
                            placeholder="Masukkan 16 Digit NIK" value="{{ old('login') }}">
                    </div>

                    <div>
                        <label class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-2 ml-1">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                class="w-full bg-slate-50 border-none rounded-xl sm:rounded-2xl px-5 py-3.5 sm:px-6 sm:py-4 text-sm sm:text-base text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all outline-none"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600 transition-colors px-1">
                                <i id="eye-icon" class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    @if ($errors->any())
                    <div class="bg-red-50 p-3 rounded-xl border border-red-100">
                        <p class="text-red-500 text-[9px] font-bold italic text-center uppercase tracking-widest leading-relaxed">
                            {{ $errors->first() }}
                        </p>
                    </div>
                    @endif

                    <div class="pt-2 space-y-3">
                        <button type="submit"
                            class="w-full bg-slate-900 text-white py-4 sm:py-5 rounded-xl sm:rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] sm:tracking-[0.3em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/20 active:scale-[0.96]">
                            Masuk Sekarang <i class="fas fa-arrow-right ml-2"></i>
                        </button>

                        <a href="{{ url('/') }}"
                            class="w-full bg-blue-500 text-white py-4 sm:py-5 rounded-xl sm:rounded-2xl font-black text-[10px] sm:text-xs uppercase tracking-[0.2em] sm:tracking-[0.3em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/20 active:scale-[0.96] flex justify-center items-center">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali Ke Website
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <p class="text-center mt-6 sm:mt-8 text-slate-400 text-[9px] font-bold uppercase tracking-widest italic">
            © 2026 DESA CAMPLONG II
        </p>
    </div>

    <script>
        // Fungsi Toggle Password tetap menggunakan vanilla JS
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function updatePlaceholder(role) {
            const label = document.getElementById('label-login');
            const input = document.getElementById('login-input');
            if(role === 'admin') {
                label.innerText = 'Username Admin / Email';
                input.placeholder = 'Contoh: admin_camplong';
            } else {
                label.innerText = 'NIK Warga';
                input.placeholder = 'Masukkan 16 Digit NIK';
            }
        }
    </script>
</body>
</html>