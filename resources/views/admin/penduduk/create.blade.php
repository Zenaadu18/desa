@extends('layouts.admin')

@section('title', 'Tambah Data Penduduk')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tambah Penduduk Baru</h2>
            <p class="text-sm text-slate-600 mt-0.5">Tambahkan data penduduk baru ke basis data Desa Camplong II.</p>
        </div>
        <a href="{{ route('admin.penduduk.index') }}" class="civic-btn-secondary">Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.penduduk.store') }}" class="civic-card p-6 space-y-6">
        @csrf
        @include('admin.penduduk._form')
        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.penduduk.index') }}" class="civic-btn-secondary">Batal</a>
            <button type="submit" class="civic-btn-primary">Simpan Data Penduduk</button>
        </div>
    </form>
</div>
@endsection

