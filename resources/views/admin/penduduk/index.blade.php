@extends('layouts.admin')

@section('title', 'Manajemen Data Penduduk')

@section('content')
<div class="space-y-6 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Data Penduduk Desa</h2>
            <p class="text-sm text-slate-600 mt-0.5">Kelola data penduduk, status peristiwa (hidup/meninggal/pindah), kesehatan, dan penerima bantuan sosial.</p>
        </div>
        <a href="{{ route('admin.penduduk.create') }}" class="civic-btn-primary shrink-0 self-start sm:self-auto">
            <i class="fas fa-user-plus text-xs" aria-hidden="true"></i>
            <span>Tambah Penduduk</span>
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <a href="{{ route('admin.penduduk.index', ['status_dasar' => 'hidup']) }}" class="civic-card-interactive p-4">
            <p class="text-xs text-slate-500">Penduduk Hidup</p>
            <p class="mt-1 text-2xl font-bold text-emerald-700 tabular-nums">{{ number_format($totalHidup, 0, ',', '.') }}</p>
        </a>
        <a href="{{ route('admin.penduduk.index', ['status_dasar' => 'meninggal']) }}" class="civic-card-interactive p-4">
            <p class="text-xs text-slate-500">Tercatat Meninggal</p>
            <p class="mt-1 text-2xl font-bold text-rose-700 tabular-nums">{{ number_format($totalMeninggal, 0, ',', '.') }}</p>
        </a>
        <a href="{{ route('admin.penduduk.index', ['status_dasar' => 'pindah']) }}" class="civic-card-interactive p-4">
            <p class="text-xs text-slate-500">Tercatat Pindah</p>
            <p class="mt-1 text-2xl font-bold text-amber-700 tabular-nums">{{ number_format($totalPindah, 0, ',', '.') }}</p>
        </a>
        <a href="{{ route('admin.penduduk.index', ['bantuan' => 'pkh']) }}" class="civic-card-interactive p-4">
            <p class="text-xs text-slate-500">Penerima Bansos</p>
            <p class="mt-1 text-2xl font-bold text-blue-700 tabular-nums">{{ number_format($totalBansos, 0, ',', '.') }}</p>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.penduduk.index') }}" class="civic-card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label for="q-penduduk" class="civic-label">Cari NIK / KK / Nama</label>
            <input id="q-penduduk" type="search" name="search" value="{{ request('search') }}" placeholder="Ketik NIK atau nama..." class="civic-input text-xs py-2">
        </div>
        <div>
            <label for="q-status" class="civic-label">Status</label>
            <select id="q-status" name="status_dasar" class="civic-input text-xs py-2">
                <option value="">Semua Status</option>
                <option value="hidup" @selected(request('status_dasar') === 'hidup')>Hidup</option>
                <option value="meninggal" @selected(request('status_dasar') === 'meninggal')>Meninggal</option>
                <option value="pindah" @selected(request('status_dasar') === 'pindah')>Pindah</option>
            </select>
        </div>
        <div>
            <label for="q-dusun" class="civic-label">Dusun</label>
            <select id="q-dusun" name="dusun" class="civic-input text-xs py-2">
                <option value="">Semua Dusun</option>
                @foreach($dusunList as $dsn)
                    <option value="{{ $dsn }}" @selected(request('dusun') === $dsn)>{{ $dsn }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="q-bantuan" class="civic-label">Bantuan / Indikator</label>
            <select id="q-bantuan" name="bantuan" class="civic-input text-xs py-2">
                <option value="">Semua</option>
                <option value="pkh" @selected(request('bantuan') === 'pkh')>Penerima PKH</option>
                <option value="bpnt" @selected(request('bantuan') === 'bpnt')>Penerima BPNT</option>
                <option value="blt_dd" @selected(request('bantuan') === 'blt_dd')>Penerima BLT-DD</option>
                <option value="miskin" @selected(request('bantuan') === 'miskin')>Kurang Mampu</option>
                <option value="stunting" @selected(request('bantuan') === 'stunting')>Stunting</option>
                <option value="bpjs" @selected(request('bantuan') === 'bpjs')>Peserta BPJS</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="civic-btn-primary text-xs py-2 px-4 flex-1">Filter</button>
            @if(request()->hasAny(['search', 'status_dasar', 'dusun', 'bantuan']))
                <a href="{{ route('admin.penduduk.index') }}" class="civic-btn-secondary text-xs py-2 px-3">Reset</a>
            @endif
        </div>
    </form>

    <div class="civic-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="px-5 py-3.5">NIK &amp; Nama</th>
                        <th class="px-5 py-3.5">Wilayah &amp; Pekerjaan</th>
                        <th class="px-5 py-3.5">Bantuan &amp; BPJS</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($penduduks as $p)
                        @php
                            $statusBadge = match($p->status_dasar) {
                                'meninggal' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'pindah'    => 'bg-amber-50 text-amber-700 border-amber-200',
                                default     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $p->nama }}</p>
                                <p class="text-xs font-mono text-slate-500 tabular-nums">NIK: {{ $p->nik }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">
                                <p class="font-medium text-slate-800">{{ $p->dusun ?: '-' }} @if($p->rt || $p->rw) (RT {{ $p->rt ?: '-' }}/RW {{ $p->rw ?: '-' }}) @endif</p>
                                <p class="text-slate-500">{{ $p->pekerjaan ?: '-' }} &middot; {{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    @if($p->penerima_pkh) <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold">PKH</span> @endif
                                    @if($p->penerima_bpnt) <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold">BPNT</span> @endif
                                    @if($p->penerima_blt_dd) <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">BLT-DD</span> @endif
                                    @if($p->punya_bpjs) <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">BPJS</span> @endif
                                    @if($p->is_stunting) <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Stunting</span> @endif
                                    @if(!$p->penerima_pkh && !$p->penerima_bpnt && !$p->penerima_blt_dd && !$p->punya_bpjs && !$p->is_stunting)
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-semibold capitalize {{ $statusBadge }}">
                                    {{ $p->status_dasar ?? 'hidup' }}
                                </span>
                                @if($p->tanggal_peristiwa)
                                    <p class="text-[11px] text-slate-500 mt-1 tabular-nums">{{ $p->tanggal_peristiwa->format('d/m/Y') }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                        onclick='openStatusDialog(@json($p->id), @json($p->nama), @json($p->status_dasar ?? "hidup"), @json($p->tanggal_peristiwa?->format("Y-m-d") ?? ""), @json($p->keterangan ?? ""))'
                                        class="civic-btn-secondary text-xs py-1.5 px-2.5" title="Catat Meninggal / Pindah / Hidup">
                                        Peristiwa
                                    </button>
                                    <a href="{{ route('admin.penduduk.edit', $p->id) }}" class="civic-btn-secondary text-xs py-1.5 px-2.5">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Data penduduk tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penduduks->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $penduduks->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Dialog Cepat Catat Peristiwa (Meninggal / Pindah / Hidup) --}}
<dialog id="modalStatusPenduduk" closedby="any" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl">
    <form id="formStatusPenduduk" method="POST" class="p-6 space-y-4">
        @csrf
        @method('PATCH')
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Perbarui Status Penduduk</h3>
                <p id="statusNamaWarga" class="text-xs text-slate-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="document.getElementById('modalStatusPenduduk').close()" aria-label="Tutup"
                class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-600 flex items-center justify-center">
                <i class="fas fa-times text-xs" aria-hidden="true"></i>
            </button>
        </div>

        <div>
            <label for="st-dasar" class="civic-label">Status Kependudukan</label>
            <select id="st-dasar" name="status_dasar" class="civic-input" required>
                <option value="hidup">Hidup</option>
                <option value="meninggal">Meninggal Dunia</option>
                <option value="pindah">Pindah Keluar</option>
            </select>
        </div>

        <div>
            <label for="st-tgl" class="civic-label">Tanggal Peristiwa (jika meninggal/pindah)</label>
            <input id="st-tgl" type="date" name="tanggal_peristiwa" class="civic-input">
        </div>

        <div>
            <label for="st-ket" class="civic-label">Keterangan</label>
            <textarea id="st-ket" name="keterangan" rows="2" class="civic-input" placeholder="Opsional..."></textarea>
        </div>

        <p class="text-[11px] text-slate-500">
            Jika diubah ke Meninggal/Pindah, data tetap tersimpan sebagai arsip dan akun login warga terkait otomatis dinonaktifkan.
        </p>

        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="document.getElementById('modalStatusPenduduk').close()" class="civic-btn-secondary">Batal</button>
            <button type="submit" class="civic-btn-primary">Simpan Status</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    function openStatusDialog(id, nama, status, tgl, ket) {
        const dlg = document.getElementById('modalStatusPenduduk');
        const form = document.getElementById('formStatusPenduduk');
        form.action = "{{ url('admin/penduduk') }}/" + id + "/status";
        document.getElementById('statusNamaWarga').textContent = nama;
        document.getElementById('st-dasar').value = status || 'hidup';
        document.getElementById('st-tgl').value = tgl || '';
        document.getElementById('st-ket').value = ket || '';
        dlg.showModal();
    }
</script>
@endpush

