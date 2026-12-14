@extends('layouts.admin')

@section('title', 'Detail Permohonan')

@section('content')
<div class="p-6 bg-slate-50 min-h-screen">
    {{-- Header Navigation --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.pengajuan.index') }}"
                class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-200 text-slate-400 hover:text-blue-600 transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Detail Pengajuan</h1>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-wider italic">ID Registrasi: #{{
                    $pengajuan->id }}{{ date('Ymd') }}</p>
            </div>
        </div>

        {{-- Tombol Cetak PDF Utama --}}
        <a href="{{ route('admin.pengajuan.cetak_pdf', $pengajuan->id) }}"
            class="px-6 py-3 bg-emerald-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all flex items-center gap-2">
            <i class="fas fa-file-pdf"></i> Cetak Surat Permohonan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri: Profil Pemohon & Data Formulir --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Card Profil --}}
            <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 p-8">
                <div class="flex items-center gap-6 mb-8 border-b border-slate-50 pb-6">
                    <div
                        class="w-20 h-20 bg-slate-200 rounded-3xl overflow-hidden shadow-xl shadow-blue-100 border-4 border-white flex items-center justify-center">
                        <img src="{{ asset('storage/officials/default.png') }}" alt="User Avatar"
                            class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-800 uppercase">{{ $pengajuan->user->name }}</h2>
                        <p class="text-sm text-blue-600 font-bold tracking-widest uppercase">NIK: {{
                            $pengajuan->user->nik }}</p>
                        <p class="text-sm text-emerald-600 font-bold tracking-widest uppercase mt-1">No HP: {{
                            $pengajuan->no_hp ?? '-' }}</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-black uppercase tracking-tighter flex items-center">
                                <i class="fas fa-calendar-alt mr-1"></i> Diajukan: {{ $pengajuan->created_at->translatedFormat('d F Y H:i') }}
                            </span>
                            @if($pengajuan->no_hp)
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', $pengajuan->no_hp) }}" target="_blank" class="px-3 py-1 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-colors rounded-lg text-[10px] font-black uppercase tracking-tighter flex items-center">
                                <i class="fab fa-whatsapp mr-1 text-base"></i> Hubungi via WA
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">
                    Informasi Formulir ({{ $pengajuan->layanan->nama_layanan }})
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($pengajuan->detail && $pengajuan->detail->data_form)
                    @php
                    // Memastikan data diubah menjadi array, baik itu sudah array maupun masih string JSON
                    $items = is_array($pengajuan->detail->data_form)
                    ? $pengajuan->detail->data_form
                    : json_decode($pengajuan->detail->data_form, true);
                    @endphp

                    {{-- Cek apakah hasil decode berhasil dan merupakan array --}}
                    @if(is_array($items))
                    @foreach($items as $key => $value)
                    <div
                        class="p-4 bg-white/50 backdrop-blur-sm rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                        <label class="block text-[9px] font-black text-blue-500 uppercase mb-1 tracking-wider">
                            {{ str_replace('_', ' ', $key) }}
                        </label>

                        <p class="text-sm font-bold text-slate-700">
                            {{ empty($value) ? '-' : $value }}
                        </p>
                    </div>
                    @endforeach
                    @else
                    {{-- Jika JSON rusak atau isinya kosong --}}
                    <div
                        class="col-span-full p-8 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <p class="text-slate-400 text-xs italic">Format data formulir tidak valid.</p>
                    </div>
                    @endif
                    @else
                    <div
                        class="col-span-full p-8 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <p class="text-slate-400 text-xs italic">Data formulir tidak tersedia.</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Card Lampiran Berkas --}}
            <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 p-8">
                <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Lampiran Dokumen Warga
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($pengajuan->lampiran as $file)
                    <div
                        class="group p-4 bg-white rounded-2xl border border-slate-200 hover:border-blue-400 transition-all flex items-center justify-between shadow-sm hover:shadow-md">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                <i class="fas fa-file-alt text-lg"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ $file->judul_file }}</p>
                                <p class="text-xs font-bold text-slate-700 truncate w-32">{{ basename($file->path_file) }}
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            {{-- Preview Button via Modal --}}
                            <button type="button" x-data @click="$dispatch('open-preview-modal', { title: '{{ addslashes($file->judul_file) }}', url: '{{ $file->file_url }}' })"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-blue-600 hover:text-white transition-all"
                                title="Lihat">
                                <i class="fas fa-eye text-xs"></i>
                            </button>
                            {{-- Download Button --}}
                            <a href="{{ route('admin.pengajuan.downloadLampiran', $file->id) }}"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all"
                                title="Unduh">
                                <i class="fas fa-download text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 text-center py-8 border-2 border-dashed border-slate-100 rounded-3xl">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Tidak ada lampiran dokumen.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Aksi Status Admin --}}
        <div class="space-y-6">
            <div class="bg-slate-900 rounded-[32px] shadow-2xl p-8 text-white relative overflow-hidden">
                {{-- Efek dekorasi background --}}
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-600/20 rounded-full blur-3xl"></div>

                <h3 class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] mb-6 relative z-10">Tindakan
                    Admin</h3>

                <form action="{{ route('admin.pengajuan.updateStatus', $pengajuan->id) }}" method="POST"
                    class="relative z-10">
                    @csrf
                    @method('PATCH')

                    <div class="mb-6">
                        <label class="block text-[10px] font-bold uppercase mb-3 opacity-60">Ubah Status Menjadi</label>
                        <select name="status"
                            class="w-full bg-white/10 border border-white/10 rounded-2xl px-4 py-3 text-sm font-bold focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            <option value="proses" class="text-slate-800" {{ $pengajuan->status == 'proses' ? 'selected'
                                : '' }}>Diproses (Sedang Dikerjakan)</option>
                            <option value="selesai" class="text-slate-800" {{ $pengajuan->status == 'selesai' ?
                                'selected' : '' }}>Selesai (Surat Siap)</option>
                            <option value="ditolak" class="text-slate-800" {{ $pengajuan->status == 'ditolak' ?
                                'selected' : '' }}>Ditolak (Berkas Salah)</option>
                        </select>
                    </div>

                    <div class="mb-8">
                        <label class="block text-[10px] font-bold uppercase mb-3 opacity-60">Catatan Untuk Warga</label>
                        <textarea name="catatan_admin" rows="4"
                            class="w-full bg-white/10 border border-white/10 rounded-2xl px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none transition-all placeholder:text-white/20"
                            placeholder="Contoh: Foto KTP kurang jelas, harap upload ulang...">{{ $pengajuan->catatan_admin }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-4 bg-blue-600 hover:bg-blue-500 text-white rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-blue-900/50 transition-all active:scale-95">
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            {{-- Info Box --}}
            <div class="bg-blue-50 border border-blue-100 rounded-[24px] p-6">
                <div class="flex gap-4">
                    <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                    <p class="text-[11px] font-medium text-blue-800 leading-relaxed">
                        Perubahan status akan langsung muncul di dashboard warga. Gunakan catatan untuk memberikan
                        instruksi jika pengajuan ditolak.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection