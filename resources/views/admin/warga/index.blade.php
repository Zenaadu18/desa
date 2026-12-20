@extends('layouts.admin')

@section('title', 'Manajemen Akun Warga')

@section('content')
<div class="space-y-6 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Akun Warga</h2>
            <p class="text-sm text-slate-600 mt-0.5">Kelola akun login warga untuk portal Layanan Mandiri Surat &amp; Pengaduan.</p>
        </div>
        <button type="button" onclick="document.getElementById('modalTambahWarga').showModal()" class="civic-btn-primary shrink-0 self-start sm:self-auto">
            <i class="fas fa-user-plus text-xs" aria-hidden="true"></i>
            <span>Buat Akun Warga</span>
        </button>
    </div>

    <form method="GET" action="{{ route('admin.warga.index') }}" class="civic-card p-4 flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1 w-full">
            <label for="q-warga" class="civic-label">Cari Akun Warga</label>
            <input id="q-warga" type="search" name="search" value="{{ request('search') }}" placeholder="Nama, NIK 16 digit, atau email..." class="civic-input text-xs py-2">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="civic-btn-primary text-xs py-2 px-4">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.warga.index') }}" class="civic-btn-secondary text-xs py-2 px-3">Reset</a>
            @endif
        </div>
    </form>

    <div class="civic-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="px-5 py-3.5">Warga &amp; Email</th>
                        <th class="px-5 py-3.5">NIK Login</th>
                        <th class="px-5 py-3.5">Sinkronisasi Penduduk</th>
                        <th class="px-5 py-3.5">Status Akun</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($wargas as $w)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $w->name }}</p>
                                <p class="text-xs text-slate-500">{{ $w->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-700 tabular-nums">
                                {{ $w->nik ?: '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                @if($w->penduduk)
                                    <span class="rounded-md bg-emerald-50 border border-emerald-200 px-2 py-0.5 font-semibold text-emerald-700">
                                        Terhubung ({{ $w->penduduk->status_dasar ?? 'hidup' }})
                                    </span>
                                @else
                                    <span class="text-slate-400">Belum terhubung NIK</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                @if($w->trashed())
                                    <span class="rounded-md bg-rose-50 border border-rose-200 px-2 py-0.5 font-semibold text-rose-700">Nonaktif</span>
                                @else
                                    <span class="rounded-md bg-blue-50 border border-blue-200 px-2 py-0.5 font-semibold text-blue-700">Aktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                        onclick='openEditWarga(@json($w->id), @json($w->name), @json($w->nik ?? ""), @json($w->email), @json($w->trashed()))'
                                        class="civic-btn-secondary text-xs py-1.5 px-2.5">
                                        Edit / Reset Password
                                    </button>
                                    @if(!$w->trashed())
                                        <form method="POST" action="{{ route('admin.warga.destroy', $w->id) }}" onsubmit="return confirm('Nonaktifkan akun warga ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada akun warga yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($wargas->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $wargas->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Dialog Tambah Akun Warga --}}
<dialog id="modalTambahWarga" closedby="any" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl">
    <form method="POST" action="{{ route('admin.warga.store') }}" class="p-6 space-y-4">
        @csrf
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-900">Buat Akun Login Warga</h3>
            <button type="button" onclick="document.getElementById('modalTambahWarga').close()" aria-label="Tutup"
                class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-600 flex items-center justify-center">
                <i class="fas fa-times text-xs" aria-hidden="true"></i>
            </button>
        </div>

        @if($pendudukSiapDaftar->isNotEmpty())
            <div>
                <label for="pick-penduduk" class="civic-label">Pilih dari Data Penduduk (Opsional)</label>
                <select id="pick-penduduk" class="civic-input text-xs" onchange="fillFromPenduduk(this)">
                    <option value="">-- Isi manual atau pilih penduduk --</option>
                    @foreach($pendudukSiapDaftar as $pd)
                        <option value="{{ $pd->nik }}" data-nama="{{ $pd->nama }}">{{ $pd->nama }} ({{ $pd->nik }})</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label for="add-nik" class="civic-label">NIK 16 Digit *</label>
            <input id="add-nik" type="text" name="nik" maxlength="16" required class="civic-input font-mono">
        </div>
        <div>
            <label for="add-name" class="civic-label">Nama Lengkap *</label>
            <input id="add-name" type="text" name="name" required class="civic-input">
        </div>
        <div>
            <label for="add-email" class="civic-label">Email *</label>
            <input id="add-email" type="email" name="email" required class="civic-input">
        </div>
        <div>
            <label for="add-pass" class="civic-label">Password Awal (min. 8 karakter) *</label>
            <input id="add-pass" type="password" name="password" minlength="8" required class="civic-input">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="document.getElementById('modalTambahWarga').close()" class="civic-btn-secondary">Batal</button>
            <button type="submit" class="civic-btn-primary">Simpan Akun</button>
        </div>
    </form>
</dialog>

{{-- Dialog Edit / Reset Password Warga --}}
<dialog id="modalEditWarga" closedby="any" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl">
    <form id="formEditWarga" method="POST" class="p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-900">Edit &amp; Reset Password Warga</h3>
            <button type="button" onclick="document.getElementById('modalEditWarga').close()" aria-label="Tutup"
                class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-600 flex items-center justify-center">
                <i class="fas fa-times text-xs" aria-hidden="true"></i>
            </button>
        </div>

        <div>
            <label for="edit-nik" class="civic-label">NIK 16 Digit *</label>
            <input id="edit-nik" type="text" name="nik" maxlength="16" required class="civic-input font-mono">
        </div>
        <div>
            <label for="edit-name" class="civic-label">Nama Lengkap *</label>
            <input id="edit-name" type="text" name="name" required class="civic-input">
        </div>
        <div>
            <label for="edit-email" class="civic-label">Email *</label>
            <input id="edit-email" type="email" name="email" required class="civic-input">
        </div>
        <div>
            <label for="edit-pass" class="civic-label">Password Baru (kosongkan jika tidak diubah)</label>
            <input id="edit-pass" type="password" name="password" minlength="8" class="civic-input">
        </div>

        <label id="restoreWrap" class="hidden items-center gap-2 text-xs font-semibold text-emerald-700">
            <input type="checkbox" name="restore" value="1">
            <span>Aktifkan kembali akun warga ini</span>
        </label>

        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="document.getElementById('modalEditWarga').close()" class="civic-btn-secondary">Batal</button>
            <button type="submit" class="civic-btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    function fillFromPenduduk(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        if (!opt || !opt.value) return;
        document.getElementById('add-nik').value = opt.value;
        document.getElementById('add-name').value = opt.dataset.nama || '';
        const slug = (opt.dataset.nama || 'warga').toLowerCase().replace(/[^a-z0-9]+/g, '.').replace(/^\.+|\.+$/g, '');
        if (!document.getElementById('add-email').value) {
            document.getElementById('add-email').value = slug + '@warga.desa.id';
        }
    }

    function openEditWarga(id, name, nik, email, isTrashed) {
        const dlg = document.getElementById('modalEditWarga');
        const form = document.getElementById('formEditWarga');
        form.action = "{{ url('admin/warga') }}/" + id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-nik').value = nik;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-pass').value = '';
        const restoreWrap = document.getElementById('restoreWrap');
        if (isTrashed) {
            restoreWrap.classList.remove('hidden');
            restoreWrap.classList.add('flex');
        } else {
            restoreWrap.classList.add('hidden');
            restoreWrap.classList.remove('flex');
        }
        dlg.showModal();
    }
</script>
@endpush

