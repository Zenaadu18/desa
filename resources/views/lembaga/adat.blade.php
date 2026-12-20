@extends('lembaga.layout')

@section('lembaga_title', 'Lembaga Adat & Tokoh Masyarakat')
@section('lembaga_subtitle', 'Pelestari tradisi "Sanaplo" dan penjaga nilai-nilai luhur masyarakat Meto di Camplong II.')
@section('lembaga_breadcrumb', 'Lembaga Adat')

@section('lembaga_content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 space-y-4" data-reveal="up">
        <div>
            <p class="civic-eyebrow mb-1">Kearifan Lokal</p>
            <h2 class="civic-heading">Peran Tokoh Adat</h2>
        </div>
        <p class="text-sm text-desa-body leading-relaxed">
            Lembaga Adat memiliki peran sentral dalam menyelesaikan sengketa sosial melalui pendekatan kekeluargaan, mengatur jalannya upacara adat, serta memastikan identitas luhur <strong>"Sanaplo"</strong> tetap hidup di tengah generasi muda Desa Camplong II.
        </p>
    </div>

    <aside class="lg:col-span-4 rounded-2xl bg-desa-900 text-white p-6" data-reveal="left" style="--reveal-delay: 60ms">
        <i class="fas fa-monument text-desa-400 text-2xl mb-3" aria-hidden="true"></i>
        <h3 class="font-display text-sm font-bold text-white">Identitas Budaya</h3>
        <p class="mt-2 text-xs text-[#d6eaec] leading-relaxed">
            Menjaga keharmonisan masyarakat melalui musyawarah adat, tata krama Meto, dan pelestarian tradisi desa.
        </p>
    </aside>
</div>
@endsection
