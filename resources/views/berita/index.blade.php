@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20" x-data="{ query: '' }">
    <x-page-header
        eyebrow="Publikasi Resmi"
        title="Warta Desa Camplong II"
        subtitle="Berita kegiatan pemerintahan, pembangunan, dan pengumuman resmi untuk masyarakat desa."
        :breadcrumbs="[['label' => 'Berita']]"
    />

    <div class="civic-container -mt-10 relative z-20 space-y-6">
        <div class="civic-card p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs font-medium text-slate-600">
                Menampilkan <span class="font-bold text-slate-900 tabular-nums">{{ $beritas->count() }}</span> artikel berita
            </p>
            <div class="relative w-full sm:w-72">
                <label for="filter-berita" class="sr-only">Filter judul berita</label>
                <input id="filter-berita" type="search" x-model="query" placeholder="Saring judul atau kategori..."
                    class="civic-input py-2.5 pl-9 pr-4 text-xs">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs" aria-hidden="true"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($beritas as $item)
                @php
                    $gambarPath = $item->gambar
                        ? (str_starts_with($item->gambar, 'berita/') ? asset('storage/' . $item->gambar) : asset('storage/berita/' . $item->gambar))
                        : null;
                    $searchText = strtolower($item->judul . ' ' . ($item->kategori ?? ''));
                @endphp
                <article x-show="query === '' || {{ Js::from($searchText) }}.includes(query.toLowerCase())"
                    class="civic-card-interactive overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        @if($gambarPath)
                            <img src="{{ $gambarPath }}" width="640" height="400" loading="lazy" decoding="async"
                                class="w-full h-full object-cover" alt="{{ $item->judul }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <i class="fas fa-newspaper text-3xl" aria-hidden="true"></i>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-2">
                            <span class="font-semibold text-blue-700">{{ $item->kategori ?? 'Berita' }}</span>
                            <time datetime="{{ $item->created_at->toDateString() }}" class="tabular-nums">
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </time>
                        </div>

                        <h2 class="text-base font-bold text-slate-900 leading-snug line-clamp-2 mb-2">
                            <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-blue-700 transition-colors">
                                {{ $item->judul }}
                            </a>
                        </h2>

                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed flex-1">
                            {{ Str::limit(strip_tags($item->konten), 110) }}
                        </p>

                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <a href="{{ route('berita.show', $item->slug) }}"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-900">
                                <span>Baca selengkapnya</span>
                                <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full civic-card p-12 text-center">
                    <p class="text-sm font-medium text-slate-500">Belum ada berita yang diterbitkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
