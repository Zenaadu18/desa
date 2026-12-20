@extends('layouts.admin')

@section('title', 'Edit Data Penduduk')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Data Penduduk</h2>
            <p class="text-sm text-slate-600 mt-0.5">{{ $penduduk->nama }} (NIK: {{ $penduduk->nik }})</p>
        </div>
        <a href="{{ route('admin.penduduk.index') }}" class="civic-btn-secondary">Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.penduduk.update', $penduduk->id) }}" class="civic-card p-6 space-y-6">
        @csrf
        @method('PUT')
        @include('admin.penduduk._form')
        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.penduduk.index') }}" class="civic-btn-secondary">Batal</a>
            <button type="submit" class="civic-btn-primary">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection

