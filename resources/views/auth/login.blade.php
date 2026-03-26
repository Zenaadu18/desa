<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BPAD NTT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="h-full flex items-center justify-center p-6 font-['Plus_Jakarta_Sans']">
    <div class="max-w-md w-full">
        <div class="text-center mb-10">
            <img src="{{ asset('img/logo/nttlogo.png') }}" class="w-16 mx-auto mb-4" alt="Logo">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tighter">BPAD <span
                    class="text-blue-600">NTT</span></h1>
            <p class="text-slate-500 font-bold text-sm uppercase tracking-widest mt-2">Panel Administrator Website</p>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200 border border-white">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    {{-- Ganti bagian input email dengan ini --}}
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-2 ml-1">
                            Email atau Username
                        </label>
                        <input type="text" name="login" required
                            class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all outline-none"
                            placeholder="admin_bpad atau admin@nttprov.go.id" value="{{ old('login') }}">
                    </div>

                    <div>
                        <label
                            class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-2 ml-1">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-slate-900 font-bold focus:ring-4 focus:ring-blue-600/10 transition-all outline-none"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePassword()"
                                class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600 transition-colors">
                                <i id="eye-icon" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    @if ($errors->any())
                    <div class="bg-red-50 p-4 rounded-xl border border-red-100">
                        <p class="text-red-500 text-xs font-bold italic text-center">{{ $errors->first() }}</p>
                    </div>
                    @endif

                    <button type="submit"
                        class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/20 active:scale-[0.98]">
                        Masuk Ke Panel <i class="fas fa-sign-in-alt ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
        <p class="text-center mt-8 text-slate-400 text-[10px] font-bold uppercase tracking-widest">© 2026 BAPENDA
            PROVINSI NTT</p>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>