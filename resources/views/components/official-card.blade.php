@props([
    'official',
    'badge' => 'Perangkat Desa',
    'featured' => false,
    'fallbackTask' => 'Melaksanakan tugas pokok dan fungsi pelayanan pemerintahan desa.',
    'accent' => 'blue',
])

@php
    $payload = [
        'name' => $official->name,
        'position' => $official->position,
        'photo' => $official->photo,
        'profile' => $official->profile ?? '',
        'task_function' => $official->task_function ?: $fallbackTask,
        'badge' => $badge,
    ];

    $badgeClasses = $accent === 'amber'
        ? 'border-desa-200 bg-desa-100 text-desa-800'
        : 'border-desa-200 bg-desa-50 text-desa-700';
@endphp

@if ($featured)
    <button
        type="button"
        @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($payload) }})"
        class="group w-full text-left rounded-2xl border border-desa-line bg-desa-50/70 p-4 sm:p-6 transition-all duration-200 hover:border-desa-700/50 hover:bg-white hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700"
    >
        <div class="grid grid-cols-1 sm:grid-cols-[200px_1fr] gap-5 sm:gap-6 items-center">
            <div class="relative mx-auto sm:mx-0 w-44 sm:w-full aspect-[4/5] overflow-hidden rounded-xl border border-desa-line bg-desa-100">
                <img
                    src="{{ $official->photo }}"
                    alt="Foto {{ $official->name }}"
                    width="320"
                    height="400"
                    class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.03]"
                >
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-2.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider {{ $badgeClasses }}">
                        <i class="fa-solid fa-shield-halved text-[9px]" aria-hidden="true"></i>
                        {{ $badge }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-desa-muted">
                        <i class="fa-regular fa-id-badge text-desa-400" aria-hidden="true"></i>
                        {{ $official->position }}
                    </span>
                </div>

                <h2 class="font-display text-lg sm:text-xl font-bold tracking-tight text-desa-950 group-hover:text-desa-700 transition-colors">
                    {{ $official->name }}
                </h2>

                <p class="mt-2 text-xs sm:text-sm leading-relaxed text-desa-body line-clamp-3">
                    {{ $official->task_function ?: $fallbackTask }}
                </p>

                <div class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-desa-700">
                    <span>Lihat Profil &amp; Tupoksi Lengkap</span>
                    <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </button>
@else
    <button
        type="button"
        @click="$dispatch('open-official-dialog', {{ \Illuminate\Support\Js::from($payload) }})"
        class="civic-card-interactive group flex h-full w-full flex-col overflow-hidden p-3 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-desa-700"
    >
        <div class="relative aspect-[4/5] w-full overflow-hidden rounded-xl border border-desa-100 bg-desa-100">
            <img
                src="{{ $official->photo }}"
                alt="Foto {{ $official->name }}"
                width="320"
                height="400"
                loading="lazy"
                class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.03]"
            >
            <span class="absolute top-2.5 left-2.5 rounded-md bg-desa-900/85 px-2 py-0.5 font-mono text-[9px] font-semibold uppercase tracking-wider text-white">
                {{ $badge }}
            </span>
        </div>

        <div class="flex flex-1 flex-col justify-between pt-3 px-0.5">
            <div>
                <h3 class="font-display text-sm font-bold leading-snug text-desa-950 line-clamp-2 group-hover:text-desa-700 transition-colors">
                    {{ $official->name }}
                </h3>
                <p class="mt-1 text-[11px] font-medium text-desa-muted line-clamp-2">
                    {{ $official->position }}
                </p>
            </div>

            <div class="mt-3 flex items-center justify-between border-t border-desa-100 pt-2.5 text-[11px] font-semibold text-desa-700">
                <span>Detail Profil</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-desa-400 group-hover:text-desa-700 transition-colors" aria-hidden="true"></i>
            </div>
        </div>
    </button>
@endif

