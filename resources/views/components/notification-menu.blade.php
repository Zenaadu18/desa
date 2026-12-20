@props([
    'variant' => 'desktop', // desktop | mobile | admin
])

@auth
@php
    $unreadList = Auth::user()->unreadNotifications;
    $unreadCount = $unreadList->count();
    $btnClass = match($variant) {
        'mobile' => 'relative w-10 h-10 flex items-center justify-center rounded-xl text-white hover:bg-white/10 transition-colors',
        'admin' => 'relative w-10 h-10 flex items-center justify-center rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors',
        default => 'relative w-10 h-10 flex items-center justify-center rounded-xl text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors',
    };
    $panelWidth = $variant === 'mobile' ? 'w-[86vw] max-w-sm' : 'w-80';
@endphp

<div class="relative" x-data="{ openNotif: false }" @keydown.escape.window="openNotif = false">
    <button type="button"
        @click="openNotif = !openNotif"
        @click.outside="openNotif = false"
        :aria-expanded="openNotif.toString()"
        aria-label="Buka notifikasi ({{ $unreadCount }} belum dibaca)"
        class="{{ $btnClass }}">
        <i class="fas fa-bell text-sm" aria-hidden="true"></i>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 min-w-[1.15rem] h-[1.15rem] px-1 rounded-full bg-amber-600 text-white text-[10px] font-bold flex items-center justify-center tabular-nums">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="openNotif"
        x-cloak
        style="display: none;"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-1"
        class="absolute right-0 mt-2 {{ $panelWidth }} bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden z-50">
        <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
            <h3 class="font-semibold text-slate-900 text-sm">Notifikasi</h3>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.markAllRead') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="text-xs text-blue-700 hover:underline font-semibold bg-transparent border-0 p-0">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 custom-scrollbar">
            @forelse($unreadList as $notification)
                <form action="{{ route('notifications.markRead', $notification->id) }}" method="POST" class="m-0 hover:bg-slate-50 transition-colors">
                    @csrf
                    <button type="submit" class="w-full text-left p-3.5 block focus:outline-none">
                        <p class="text-xs text-slate-800 font-medium leading-snug">
                            {{ $notification->data['message'] ?? 'Anda memiliki pemberitahuan baru.' }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                            <i class="far fa-clock" aria-hidden="true"></i>
                            <span>{{ $notification->created_at->diffForHumans() }}</span>
                        </p>
                    </button>
                </form>
            @empty
                <div class="p-6 text-center">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-400 mb-2">
                        <i class="fas fa-bell-slash text-base" aria-hidden="true"></i>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">Tidak ada notifikasi baru</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endauth

