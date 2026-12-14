@props([
    'eyebrow' => 'Layanan Mandiri Warga',
    'title',
    'subtitle' => null,
    'formTitle' => 'Identitas & Data Permohonan',
    'formSubtitle' => 'Pastikan data yang diisi sesuai dengan KTP dan KK asli.',
    'icon' => 'fa-file-alt',
    'submitLabel' => 'Kirim Permohonan',
    'layananId',
    'noteTitle' => 'Catatan Pelayanan',
    'noteText' => 'Semua layanan administrasi di Kantor Desa Camplong II gratis tanpa dipungut biaya.',
    'checklist' => [],
])

<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        :eyebrow="$eyebrow"
        :title="$title"
        :subtitle="$subtitle"
        :breadcrumbs="[
            ['label' => 'Layanan Mandiri', 'url' => route('pengajuan.index')],
            ['label' => $title],
        ]"
    />

    <div class="civic-container -mt-12 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- Form Kolom Kiri --}}
            <div class="lg:col-span-7">
                <div class="civic-card p-6 sm:p-8">
                    <div class="flex items-start gap-4 pb-6 mb-6 border-b border-slate-200">
                        <div class="w-11 h-11 rounded-xl bg-civic-navy text-white flex items-center justify-center shrink-0">
                            <i class="fas {{ $icon }} text-base" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">{{ $formTitle }}</h2>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $formSubtitle }}</p>
                        </div>
                    </div>

                    <form id="form-pengajuan" action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <input type="hidden" name="layanan_id" value="{{ $layananId }}">

                        {{ $slot }}

                        <x-signature-pad form-id="form-pengajuan" />

                        <button type="submit" class="civic-btn-accent w-full py-3.5 text-sm">
                            <i class="fas fa-paper-plane text-xs" aria-hidden="true"></i>
                            <span>{{ $submitLabel }}</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Info Kolom Kanan --}}
            <aside class="lg:col-span-5 space-y-5 lg:sticky lg:top-24">
                @if(!empty($checklist))
                    <div class="civic-card p-6">
                        <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-4 rounded-full bg-amber-600" aria-hidden="true"></span>
                            <span>Persyaratan Berkas Fisik</span>
                        </h3>
                        <ul class="space-y-2.5">
                            @foreach($checklist as $item)
                                <li class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <i class="fas fa-check-circle text-emerald-600 mt-0.5 shrink-0" aria-hidden="true"></i>
                                    <span class="text-xs font-medium text-slate-700 leading-relaxed">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="rounded-2xl bg-civic-navy p-6 text-white border border-slate-800">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-circle-info text-amber-400 mt-0.5" aria-hidden="true"></i>
                        <div>
                            <h4 class="text-sm font-semibold text-white">{{ $noteTitle }}</h4>
                            <p class="mt-1.5 text-xs text-slate-300 leading-relaxed">{{ $noteText }}</p>
                        </div>
                    </div>
                </div>

                @if(isset($sidebarExtra))
                    {{ $sidebarExtra }}
                @endif
            </aside>
        </div>
    </div>
</div>

