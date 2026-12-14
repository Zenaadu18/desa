@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8']) }}>
    <div class="max-w-2xl">
        @if($eyebrow)
            <p class="civic-eyebrow mb-1.5">{{ $eyebrow }}</p>
        @endif
        <h2 class="civic-heading">{{ $title }}</h2>
        @if($subtitle)
            <p class="mt-2 text-sm text-slate-600">{{ $subtitle }}</p>
        @endif
    </div>

    @if($actionHref && $actionLabel)
        <a href="{{ $actionHref }}" class="civic-btn-secondary shrink-0 self-start sm:self-auto">
            <span>{{ $actionLabel }}</span>
            <i class="fas fa-arrow-right text-xs text-slate-500" aria-hidden="true"></i>
        </a>
    @endif
</div>

