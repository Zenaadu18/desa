@extends('layouts.admin')

@section('title', 'Manajemen Otoritas & Log')

@section('content')
<div class="space-y-10 pb-10">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-emerald-500 text-white p-4 rounded-2xl shadow-lg shadow-emerald-500/20 animate-fade-in-down flex items-center">
            <i class="fas fa-check-circle mr-3 text-lg"></i>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-2xl font-black text-slate-800 tracking-tighter">MANAJEMEN ADMINISTRATOR</h3>
            <p class="text-sm text-slate-500 font-medium italic">Otoritas akses sistem BAPENDA NTT</p>
        </div>
        <button onclick="openModal('modalTambah')" 
                class="flex items-center justify-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-3.5 rounded-2xl shadow-xl shadow-blue-600/20 transition-all hover:-translate-y-1 active:scale-95 font-bold text-xs uppercase tracking-widest">
            <i class="fas fa-user-plus"></i>
            <span>Daftarkan Admin</span>
        </button>
    </div>

    {{-- TABEL DAFTAR ADMIN --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Profil Pengguna</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Level Akses</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-bold">
                    {{-- User Login (Self) --}}
                    <tr class="bg-blue-50/40">
                        <td class="px-8 py-5">
                            <div class="flex items-center space-x-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1e3a8a&color=fff&bold=true" class="w-11 h-11 rounded-2xl shadow-md border-2 border-white">
                                <div>
                                    <p class="text-sm text-slate-800">{{ auth()->user()->name }} <span class="ml-2 text-[9px] bg-blue-600 text-white px-2 py-0.5 rounded-full">SAYA</span></p>
                                    <p class="text-xs text-slate-400 font-normal tracking-tight">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] px-3 py-1 bg-white border border-blue-200 text-blue-600 rounded-lg shadow-sm">
                                {{ str_replace('_', ' ', auth()->user()->role) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <i class="fas fa-user-shield text-blue-300"></i>
                        </td>
                    </tr>

                    {{-- Admin Lainnya --}}
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center space-x-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=64748b&color=fff" class="w-11 h-11 rounded-2xl shadow-sm grayscale group-hover:grayscale-0 transition-all">
                                <div>
                                    <p class="text-sm text-slate-700">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-400 font-normal">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] px-3 py-1 {{ $user->role == 'super_admin' ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600' }} rounded-lg uppercase">
                                {{ str_replace('_', ' ', $user->role) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right space-x-2">
                            <button onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')" 
                                    class="p-2.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all active:scale-90">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akses admin ini?')">
                                @csrf @method('DELETE')
                                <button class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all active:scale-90">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- TABEL LOG AKTIVITAS --}}
    <div class="bg-slate-900 rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-800">
        <div class="p-8 border-b border-slate-800 flex items-center justify-between">
            <div>
                <h4 class="text-lg font-black text-white tracking-tighter">LOG AKTIVITAS SISTEM</h4>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-[0.2em]">Audit Trail / Keamanan</p>
            </div>
            <div class="p-3 bg-slate-800 text-slate-400 rounded-2xl">
                <i class="fas fa-history"></i>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/50">
                        <th class="px-8 py-4 text-[10px] font-black text-slate-600 uppercase tracking-widest">Waktu</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-600 uppercase tracking-widest">Eksekutor</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-600 uppercase tracking-widest">Aktivitas</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-600 uppercase tracking-widest">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 font-medium">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-800/30 transition-colors">
                        <td class="px-8 py-4 text-[11px] text-slate-500 font-mono">{{ $log->created_at->format('d M / H:i:s') }}</td>
                        <td class="px-8 py-4">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs text-blue-400 font-black tracking-tight">{{ $log->user->name ?? 'System' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <span class="px-2.5 py-1 text-[9px] font-black rounded-md uppercase tracking-tighter
                                {{ str_contains($log->activity, 'HAPUS') ? 'bg-rose-500/10 text-rose-500' : 'bg-emerald-500/10 text-emerald-500' }}">
                                {{ str_replace('_', ' ', $log->activity) }}
                            </span>
                        </td>
                        <td class="px-8 py-4 text-[11px] text-slate-400 italic">
                            {{ $log->description }}
                            <span class="block text-[9px] text-slate-600 font-mono mt-1">IP: {{ $log->ip_address }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-slate-600 font-bold italic">Belum ada catatan aktivitas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div id="modalTambah" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-md transition-all">
    <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden animate-pop">
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-10">
            @csrf
            <h3 class="text-2xl font-black text-slate-800 mb-2 uppercase tracking-tighter">Admin Baru</h3>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-8">Informasi Kredensial Pengguna</p>
            
            <div class="space-y-5">
                <input type="text" name="name" placeholder="Nama Lengkap" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all text-slate-700" required>
                <input type="email" name="email" placeholder="Email Instansi" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all text-slate-700" required>
                
                <div class="relative">
                    <input type="password" id="pass_tambah" name="password" placeholder="Password (Min 8 Karakter)" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-blue-500 focus:bg-white font-bold transition-all text-slate-700 pr-16" required>
                    <button type="button" onclick="togglePass('pass_tambah', 'icon_tambah')" class="absolute right-6 top-4 text-slate-300 hover:text-blue-600">
                        <i id="icon_tambah" class="fas fa-eye"></i>
                    </button>
                </div>

                <select name="role" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-blue-500 font-black text-slate-700">
                    <option value="admin">ADMINISTRATOR</option>
                    <option value="super_admin">SUPER ADMIN</option>
                </select>
            </div>

            <div class="mt-10 flex gap-4 font-black text-[10px] tracking-widest">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 py-5 text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200 transition-all uppercase">Batal</button>
                <button type="submit" class="flex-1 py-5 bg-blue-600 text-white rounded-2xl shadow-xl shadow-blue-600/30 hover:bg-blue-700 transition-all active:scale-95 uppercase">Daftarkan Akun</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="modalEdit" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-md transition-all">
    <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden animate-pop">
        <form id="formEdit" method="POST" class="p-10">
            @csrf @method('PUT')
            <h3 class="text-2xl font-black text-slate-800 mb-2 uppercase tracking-tighter text-orange-600">Edit Profil</h3>
            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-8">Pembaruan Otoritas Pengguna</p>
            
            <div class="space-y-5">
                <input type="text" name="name" id="edit_name" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-orange-500 font-bold text-slate-700" required>
                <input type="email" name="email" id="edit_email" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-orange-500 font-bold text-slate-700" required>
                
                <div class="relative">
                    <input type="password" id="pass_edit" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-orange-500 font-bold text-slate-700 pr-16">
                    <button type="button" onclick="togglePass('pass_edit', 'icon_edit')" class="absolute right-6 top-4 text-slate-300 hover:text-orange-500">
                        <i id="icon_edit" class="fas fa-eye"></i>
                    </button>
                </div>

                <select name="role" id="edit_role" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:border-orange-500 font-black text-slate-700">
                    <option value="admin">ADMINISTRATOR</option>
                    <option value="super_admin">SUPER ADMIN</option>
                </select>
            </div>

            <div class="mt-10 flex gap-4 font-black text-[10px] tracking-widest">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 py-5 text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200 transition-all uppercase">Batal</button>
                <button type="submit" class="flex-1 py-5 bg-orange-500 text-white rounded-2xl shadow-xl shadow-orange-500/30 hover:bg-orange-600 transition-all active:scale-95 uppercase">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.classList.add('hidden');
    }

    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function openEditModal(id, name, email, role) {
        document.getElementById('formEdit').action = `/admin/users/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        openModal('modalEdit');
    }
</script>

<style>
    @keyframes pop {
        0% { transform: scale(0.95); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    .animate-pop { animation: pop 0.2s ease-out forwards; }
</style>
@endsection