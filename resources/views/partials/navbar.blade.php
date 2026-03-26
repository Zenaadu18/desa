<nav class="bg-white border-b sticky top-0 z-50 shadow-sm relative">
    <div class="container mx-auto px-4 md:px-12 py-4 flex justify-between items-center">
        {{-- Logo Section --}}
        <a href="{{ url('/') }}" class="flex items-center space-x-3 group transition-all hover:opacity-80">
            <img src="{{ asset('img/logo/nttlogo.png') }}" alt="Logo BPAD NTT"
                class="h-10 md:h-12 w-auto object-contain">
            <div class="leading-none text-blue-900 font-bold">
                <span class="text-xl md:text-2xl block uppercase tracking-tighter">BPAD</span>
                <span class="text-[10px] text-gray-400 italic uppercase">Provinsi NTT</span>
            </div>
        </a>

        {{-- Desktop Menu --}}
        <ul class="hidden lg:flex space-x-8 items-center">
            @foreach($public_menus as $menu)
            <li class="relative group">
                <a href="{{ $menu->children->count() > 0 ? 'javascript:void(0)' : ($menu->url ?? '#') }}"
                    class="nav-menu flex items-center py-4 font-bold text-gray-700 hover:text-blue-900 transition-colors tracking-tight {{ request()->url() == $menu->url ? 'active text-blue-900' : '' }}">
                    {{ $menu->name }}
                    @if($menu->children->count() > 0)
                    <i class="fas fa-chevron-down ml-2 text-[10px] transition-transform group-hover:rotate-180"></i>
                    @endif
                </a>

                @if($menu->children->count() > 0)
                <div
                    class="dropdown-wrapper absolute left-0 w-72 bg-white shadow-2xl rounded-b-2xl border-t-4 border-blue-900 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 z-50 py-2">
                    @foreach($menu->children as $child)
                    <div class="relative group/level2">
                        <a href="{{ $child->children->count() > 0 ? 'javascript:void(0)' : ($child->url ?? '#') }}"
                            class="flex items-center justify-between px-6 py-3 text-sm font-medium text-gray-600 hover:bg-blue-50 hover:text-blue-900 transition-all border-l-4 border-transparent hover:border-blue-900">
                            <span class="flex items-center">
                                {{-- Ikon Desktop --}}
                                <i
                                    class="{{ $child->icon ?? 'fas fa-link' }} w-5 text-blue-600/50 group-hover/level2:text-blue-900 group-hover/level2:opacity-100 transition-all"></i>
                                <span class="ml-3">{{ $child->name }}</span>
                            </span>
                            @if($child->children->count() > 0)
                            <i class="fas fa-chevron-right text-[9px]"></i>
                            @endif
                        </a>

                        {{-- Level 3 --}}
                        @if($child->children->count() > 0)
                        <div
                            class="dropdown-wrapper-level3 absolute left-full top-0 w-80 bg-white shadow-2xl rounded-xl border-l-4 border-blue-900 opacity-0 invisible group-hover/level2:opacity-100 group-hover/level2:visible transition-all duration-300 transform translate-x-2 group-hover/level2:translate-x-0 z-[100] py-2">
                            @foreach($child->children as $grandChild)
                            <div class="relative group/level3">
                                <a href="{{ $grandChild->children->count() > 0 ? 'javascript:void(0)' : ($grandChild->url ?? '#') }}"
                                    class="flex items-center justify-between px-6 py-2.5 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-blue-900 transition-colors">
                                    <span>
                                        <i class="{{ $grandChild->icon ?? 'fas fa-minus' }} mr-3 w-4 opacity-40"></i>
                                        {{ $grandChild->name }}
                                    </span>
                                    @if($grandChild->children->count() > 0)
                                    <i class="fas fa-chevron-left text-[8px] opacity-50"></i>
                                    @endif
                                </a>

                                {{-- Level 4 (Muncul ke Kiri) --}}
                                @if($grandChild->children->count() > 0)
                                <div
                                    class="absolute right-full top-0 w-80 bg-white shadow-2xl rounded-xl border-r-4 border-blue-900 opacity-0 invisible group-hover/level3:opacity-100 group-hover/level3:visible transition-all duration-300 transform translate-x-2 group-hover/level3:translate-x-0 z-[110] py-2">
                                    @foreach($grandChild->children as $greatGrandChild)
                                    <a href="{{ $greatGrandChild->url ?? '#' }}"
                                        class="block px-6 py-2 text-[11px] font-medium text-gray-500 hover:bg-gray-50 hover:text-blue-900">
                                        {{ $greatGrandChild->name }}
                                    </a>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </li>
            @endforeach
        </ul>

        <button id="hamburger" class="lg:hidden text-2xl text-blue-900 focus:outline-none">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden lg:hidden shadow-2xl border-t border-gray-100 bg-white">
        <ul class="flex flex-col bg-white divide-y divide-gray-50">
            @foreach($public_menus as $menu)
            <li class="relative">
                @if($menu->children->count() > 0)
                {{-- Level 1: Menu Utama --}}
                <button onclick="toggleSub('sub-{{ $menu->id }}')"
                    class="w-full py-4 px-6 text-base font-bold text-gray-700 flex justify-between items-center bg-white">
                    {{ $menu->name }}
                    <i class="fas fa-chevron-down text-[10px] transition-transform duration-300"
                        id="icon-sub-{{ $menu->id }}"></i>
                </button>

                <div id="sub-{{ $menu->id }}" class="mobile-dropdown-content bg-gray-50 hidden">
                    @foreach($menu->children as $child)
                    <div class="border-b border-white">
                        @if($child->children->count() > 0)
                        {{-- Level 2: Child (Sama dengan Desktop: Pembayaran Pajak, BBN, dll) --}}
                        <button onclick="toggleSub('sub-{{ $child->id }}')"
                            class="w-full py-4 px-8 text-sm font-bold text-gray-700 flex justify-between items-center group">
                            <span class="flex items-center">
                                {{-- Ikon disinkronkan dengan desktop --}}
                                <i class="{{ $child->icon ?? 'fas fa-link' }} w-5 text-blue-600 mr-3 opacity-70"></i>
                                {{ $child->name }}
                            </span>
                            <i class="fas fa-chevron-down text-[9px] transition-transform duration-300"
                                id="icon-sub-{{ $child->id }}"></i>
                        </button>

                        <div id="sub-{{ $child->id }}" class="bg-gray-100 hidden">
                            @foreach($child->children as $grandChild)
                            <div class="border-b border-gray-200/50">
                                @if($grandChild->children->count() > 0)
                                {{-- Level 3: Grandchild (Prosedur Layanan, dll) --}}
                                <button onclick="toggleSub('sub-{{ $grandChild->id }}')"
                                    class="w-full py-3.5 px-12 text-sm font-semibold text-gray-600 flex justify-between items-center">
                                    <span class="flex items-center">
                                        {{-- Ikon disinkronkan dengan desktop (fas fa-minus sebagai fallback) --}}
                                        <i
                                            class="{{ $grandChild->icon ?? 'fas fa-minus' }} mr-3 w-4 text-blue-500 opacity-50"></i>
                                        {{ $grandChild->name }}
                                    </span>
                                    <i class="fas fa-chevron-down text-[8px] transition-transform duration-300"
                                        id="icon-sub-{{ $grandChild->id }}"></i>
                                </button>

                                <div id="sub-{{ $grandChild->id }}" class="bg-white hidden">
                                    {{-- Level 4: Great Grandchild --}}
                                    @foreach($grandChild->children as $greatGrandChild)
                                    <a href="{{ $greatGrandChild->url ?? '#' }}"
                                        class="flex items-center py-3 px-16 text-[11px] font-medium text-blue-800 border-b border-gray-50 bg-blue-50/20">
                                        <i
                                            class="{{ $greatGrandChild->icon ?? 'fas fa-caret-right' }} mr-2 w-3 opacity-40"></i>
                                        {{ $greatGrandChild->name }}
                                    </a>
                                    @endforeach
                                </div>
                                @else
                                {{-- Jika Grandchild tidak punya anak lagi --}}
                                <a href="{{ $grandChild->url ?? '#' }}"
                                    class="flex items-center py-3.5 px-12 text-sm font-semibold text-gray-500">
                                    <i class="{{ $grandChild->icon ?? 'fas fa-minus' }} mr-3 w-4 opacity-40"></i>
                                    {{ $grandChild->name }}
                                </a>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @else
                        {{-- Jika Child tidak punya anak (Langsung Link) --}}
                        <a href="{{ $child->url ?? '#' }}"
                            class="flex items-center px-8 py-4 text-sm font-bold text-gray-700">
                            <i class="{{ $child->icon ?? 'fas fa-link' }} w-5 text-blue-600 mr-3 opacity-70"></i>
                            <span>{{ $child->name }}</span>
                        </a>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                {{-- Menu Utama tanpa Child --}}
                <a href="{{ $menu->url ?? '#' }}" class="block py-4 px-6 text-base font-bold text-gray-700">
                    {{ $menu->name }}
                </a>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
</nav>