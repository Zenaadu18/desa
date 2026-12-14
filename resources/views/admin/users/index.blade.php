@extends('layouts.admin')

@section('title', 'Manajemen Admin & Log')

@section('content')
<div class="space-y-8 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Administrator</h2>
            <p class="text-sm text-slate-600 mt-0.5">Kelola akun pengelola sistem Website Desa Camplong II.</p>
        </div>
        <button type="button" onclick="openDialog('modalTambah')" class="civic-btn-primary shrink-0 self-start sm:self-auto">
            <i class="fas fa-user-plus text-xs" aria-hidden="true"></i>
            <span>Daftarkan Admin</span>
        </button>
    </div>

    <div class="civic-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Peran</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr class="bg-blue-50/40">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-civic-navy text-white text-xs font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">
                                        {{ auth()->user()->name }}
                                        <span class="ml-1.5 rounded-md bg-blue-700 px-2 py-0.5 text-[10px] font-semibold text-white">Anda</span>
                                    </p>
                                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="rounded-md border border-blue-200 bg-white px-2.5 py-1 text-xs font-semibold text-blue-700 capitalize">
                                {{ str_replace('_', ' ', auth()->user()->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-slate-400">
                            <i class="fas fa-user-shield" aria-hidden="true"></i>
                        </td>
                    </tr>

                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-slate-200 text-slate-700 text-xs font-bold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-md px-2.5 py-1 text-xs font-semibold capitalize {{ $user->role === 'super_admin' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                        onclick="openEditModal({{ $user->id }}, {{ Js::from($user->name) }}, {{ Js::from($user->email) }}, {{ Js::from($user->role) }})"
                                        aria-label="Edit {{ $user->name }}"
                                        class="civic-btn-secondary w-9 h-9 p-0">
                                        <i class="fas fa-edit text-xs text-blue-700" aria-hidden="true"></i>
                                    </button>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus akses admin ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $user->name }}"
                                            class="civic-btn-secondary w-9 h-9 p-0 hover:border-rose-200 hover:bg-rose-50">
                                            <i class="fas fa-trash text-xs text-rose-600" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-2xl bg-slate-900 text-slate-200 border border-slate-800 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white">Log Aktivitas Sistem</h3>
                <p class="text-xs text-slate-400">Audit trail autentikasi dan perubahan akun admin</p>
            </div>
            <i class="fas fa-history text-slate-400" aria-hidden="true"></i>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/50 text-xs font-semibold text-slate-400">
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5">Eksekutor</th>
                        <th class="px-6 py-3.5">Aktivitas</th>
                        <th class="px-6 py-3.5">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-xs">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-3.5 font-mono text-slate-400 tabular-nums">{{ $log->created_at->format('d M H:i:s') }}</td>
                            <td class="px-6 py-3.5 font-semibold text-blue-300">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-6 py-3.5">
                                <span class="rounded-md px-2 py-0.5 font-semibold {{ str_contains($log->activity, 'HAPUS') ? 'bg-rose-500/15 text-rose-300' : 'bg-emerald-500/15 text-emerald-300' }}">
                                    {{ str_replace('_', ' ', $log->activity) }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-slate-300">
                                {{ $log->description }}
                                <span class="block text-[11px] text-slate-500 font-mono mt-0.5">IP: {{ $log->ip_address }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-500">Belum ada catatan aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Native <dialog> Tambah Admin --}}
<dialog id="modalTambah" closedby="any" aria-labelledby="tambah-admin-title" class="w-full max-w-md">
    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-2xl p-6 sm:p-8 space-y-5">
        @csrf
        <div class="flex items-start justify-between">
            <div>
                <h3 id="tambah-admin-title" class="text-lg font-bold text-slate-900">Daftarkan Admin Baru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi kredensial akun pengelola desa.</p>
            </div>
            <button type="button" onclick="closeDialog('modalTambah')" aria-label="Tutup dialog"
                class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <label for="add_name" class="civic-label">Nama Lengkap</label>
                <input id="add_name" type="text" name="name" class="civic-input" placeholder="Nama lengkap" required>
            </div>
            <div>
                <label for="add_email" class="civic-label">Email</label>
                <input id="add_email" type="email" name="email" class="civic-input" placeholder="email@desacamplong2.id" required>
            </div>
            <div>
                <label for="pass_tambah" class="civic-label">Password (Min. 8 Karakter)</label>
                <div class="relative">
                    <input id="pass_tambah" type="password" name="password" class="civic-input pr-10" placeholder="Minimal 8 karakter" required>
                    <button type="button" onclick="togglePass('pass_tambah', 'icon_tambah')" aria-label="Tampilkan password"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                        <i id="icon_tambah" class="fas fa-eye text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div>
                <label for="add_role" class="civic-label">Level Akses</label>
                <select id="add_role" name="role" class="civic-input">
                    <option value="admin">Administrator</option>
                    <option value="super_admin">Super Admin</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="button" onclick="closeDialog('modalTambah')" class="civic-btn-secondary">Batal</button>
            <button type="submit" class="civic-btn-primary">Simpan Akun</button>
        </div>
    </form>
</dialog>

{{-- Native <dialog> Edit Admin --}}
<dialog id="modalEdit" closedby="any" aria-labelledby="edit-admin-title" class="w-full max-w-md">
    <form id="formEdit" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-2xl p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')
        <div class="flex items-start justify-between">
            <div>
                <h3 id="edit-admin-title" class="text-lg font-bold text-slate-900">Edit Akun Admin</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui profil atau peran administrator.</p>
            </div>
            <button type="button" onclick="closeDialog('modalEdit')" aria-label="Tutup dialog"
                class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 flex items-center justify-center">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <label for="edit_name" class="civic-label">Nama Lengkap</label>
                <input id="edit_name" type="text" name="name" class="civic-input" required>
            </div>
            <div>
                <label for="edit_email" class="civic-label">Email</label>
                <input id="edit_email" type="email" name="email" class="civic-input" required>
            </div>
            <div>
                <label for="pass_edit" class="civic-label">Password Baru (Opsional)</label>
                <div class="relative">
                    <input id="pass_edit" type="password" name="password" class="civic-input pr-10" placeholder="Kosongkan jika tidak diubah">
                    <button type="button" onclick="togglePass('pass_edit', 'icon_edit')" aria-label="Tampilkan password"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                        <i id="icon_edit" class="fas fa-eye text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div>
                <label for="edit_role" class="civic-label">Level Akses</label>
                <select id="edit_role" name="role" class="civic-input">
                    <option value="admin">Administrator</option>
                    <option value="super_admin">Super Admin</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="button" onclick="closeDialog('modalEdit')" class="civic-btn-secondary">Batal</button>
            <button type="submit" class="civic-btn-accent">Simpan Perubahan</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
    function openDialog(id) {
        const dialog = document.getElementById(id);
        if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
    }

    function closeDialog(id) {
        document.getElementById(id)?.close();
    }

    document.querySelectorAll('dialog').forEach((dlg) => {
        dlg.addEventListener('click', (e) => {
            if (e.target === dlg) dlg.close();
        });
    });

    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !hidden);
        icon.classList.toggle('fa-eye-slash', hidden);
    }

    function openEditModal(id, name, email, role) {
        document.getElementById('formEdit').action = `/admin/users/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        openDialog('modalEdit');
    }
</script>
@endpush
@endsection
