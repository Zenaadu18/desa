@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7']) }}>
    <div class="max-w-2xl">
        @if($eyebrow)
            <p class="civic-eyebrow mb-1">{{ $eyebrow }}</p>
        @endif
        <h2 class="civic-heading">{{ $title }}</h2>
        @if($subtitle)
            <p class="mt-1.5 text-sm text-desa-muted">{{ $subtitle }}</p>
        @endif
    </div>

    @if($actionHref && $actionLabel)
        <a href="{{ $actionHref }}" class="civic-btn-primary shrink-0 self-start sm:self-auto text-xs uppercase tracking-wide">
            <span>{{ $actionLabel }}</span>
            <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
        </a>
    @endif
</div>
