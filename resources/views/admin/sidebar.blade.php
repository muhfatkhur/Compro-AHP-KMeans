@php
    $sidebarTheme = $theme ?? 'dark';
    $navItems = [
        ['route' => 'admin.dashboard', 'icon' => 'fa-layer-group', 'label' => 'Dashboard'],
        ['route' => 'admin.pelanggan', 'icon' => 'fa-users', 'label' => 'Pelanggan'],
        // [DINONAKTIFKAN] Kuesioner dihilangkan
        // ['route' => 'admin.kuesioner', 'icon' => 'fa-clipboard-question', 'label' => 'Kuesioner'],
        ['route' => 'admin.konsultasi', 'icon' => 'fa-envelope-open-text', 'label' => 'Pesan Masuk'],
        ['route' => 'admin.layanan', 'icon' => 'fa-screwdriver-wrench', 'label' => 'Master Layanan'],
        ['route' => 'admin.produk', 'icon' => 'fa-box-open', 'label' => 'Katalog Produk'],
    ];
    $spkItems = [
        // [DINONAKTIFKAN] Algoritma K-Means & AHP dihilangkan
        // ['route' => 'admin.kmeans', 'icon' => 'fa-chart-pie', 'label' => 'K-Means'],
        // ['route' => 'admin.ahp', 'icon' => 'fa-scale-balanced', 'label' => 'AHP'],
    ];
@endphp

@if($sidebarTheme === 'light')
    <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-zinc-950/50 backdrop-blur-[2px] z-30 hidden lg:hidden"></div>
    <aside id="adminSidebar" class="fixed lg:static inset-y-0 left-0 w-[256px] h-full flex flex-col flex-shrink-0 z-40 bg-white text-zinc-700 border-r border-zinc-200 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <div class="h-18 h-[72px] flex items-center justify-between px-5 border-b border-zinc-100">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center min-w-0">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo Mas Das Balai Karya" class="h-8 w-auto object-contain">
            </a>
            <button type="button" onclick="toggleAdminSidebar()" aria-label="Tutup menu" class="lg:hidden w-8 h-8 rounded-lg text-zinc-500 hover:bg-zinc-100 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="flex-1 overflow-y-auto py-5 px-3 space-y-1 text-sm">
            <p class="px-3 text-[10px] font-bold text-zinc-400 uppercase tracking-[0.14em] mb-2">Menu Utama</p>
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors relative {{ $active ? 'bg-orange-50 text-orange-800 font-bold' : 'text-zinc-600 font-medium hover:bg-zinc-100 hover:text-zinc-900' }}">
                    @if($active)<span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-full bg-orange-600"></span>@endif
                    <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ $active ? 'text-orange-600' : 'text-zinc-400' }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
            @if(count($spkItems) > 0)
            <div class="pt-5 mt-5 border-t border-zinc-100">
                <p class="px-3 text-[10px] font-bold text-zinc-400 uppercase tracking-[0.14em] mb-2">Analisis SPK</p>
                @foreach($spkItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors relative {{ $active ? 'bg-orange-50 text-orange-800 font-bold' : 'text-zinc-600 font-medium hover:bg-zinc-100 hover:text-zinc-900' }}">
                        @if($active)<span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-full bg-orange-600"></span>@endif
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ $active ? 'text-orange-600' : 'text-zinc-400' }}"></i> {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
            @endif
        </div>

        <div class="p-3.5 border-t border-zinc-100 flex flex-col gap-1.5">
            <a href="{{ route('beranda') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-zinc-700 text-xs font-bold bg-zinc-50 hover:bg-orange-50 hover:text-orange-700 border border-zinc-200 hover:border-orange-200 rounded-xl transition-colors"><i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i> Lihat Website</a>
            <form action="{{ route('admin.logout') }}" method="POST">@csrf<button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-rose-700 text-xs font-semibold hover:bg-rose-50 rounded-xl transition-colors"><i class="fa-solid fa-power-off text-[11px]"></i> Akhiri Sesi</button></form>
        </div>
    </aside>

@elseif($sidebarTheme === 'dark-rail')
    {{-- Prototype Variant B: Executive Charcoal Rail paired with airy White workspace --}}
    <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-zinc-950/60 backdrop-blur-[2px] z-30 hidden lg:hidden"></div>
    <aside id="adminSidebar" class="fixed lg:static inset-y-0 left-0 w-[264px] h-full flex flex-col flex-shrink-0 z-40 bg-zinc-950 text-zinc-300 border-r border-zinc-800 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
        <div class="h-[76px] flex items-center justify-between px-5 border-b border-zinc-800/80">
            <a href="{{ route('admin.dashboard') }}" class="bg-white rounded-xl px-2.5 py-1.5 inline-flex items-center">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo Mas Das Balai Karya" class="h-7 w-auto object-contain">
            </a>
            <button type="button" onclick="toggleAdminSidebar()" aria-label="Tutup menu" class="lg:hidden w-8 h-8 rounded-lg text-zinc-400 hover:bg-zinc-800 hover:text-white flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="flex-1 overflow-y-auto py-5 px-3.5 space-y-1 text-sm">
            <p class="px-3 text-[10px] font-bold text-zinc-500 uppercase tracking-[0.16em] mb-2">Operasional</p>
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ $active ? 'bg-orange-600 text-white font-bold shadow-lg shadow-orange-950/40' : 'text-zinc-400 font-medium hover:bg-zinc-900 hover:text-white' }}">
                    <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ $active ? 'text-white' : 'text-zinc-500' }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
            @if(count($spkItems) > 0)
            <div class="pt-5 mt-5 border-t border-zinc-800/80">
                <p class="px-3 text-[10px] font-bold text-zinc-500 uppercase tracking-[0.16em] mb-2">Analisis SPK</p>
                @foreach($spkItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ $active ? 'bg-orange-600 text-white font-bold shadow-lg shadow-orange-950/40' : 'text-zinc-400 font-medium hover:bg-zinc-900 hover:text-white' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ $active ? 'text-white' : 'text-zinc-500' }}"></i> {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
            @endif
        </div>

        <div class="p-4 border-t border-zinc-800/80 flex flex-col gap-2">
            <a href="{{ route('beranda') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-zinc-200 text-xs font-bold bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 rounded-xl transition-colors"><i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-orange-400"></i> Lihat Website</a>
            <form action="{{ route('admin.logout') }}" method="POST">@csrf<button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-rose-400 text-xs font-semibold hover:bg-rose-500/10 rounded-xl transition-colors"><i class="fa-solid fa-power-off text-[11px]"></i> Akhiri Sesi</button></form>
        </div>
    </aside>

@else
    <aside class="w-[280px] h-full flex flex-col flex-shrink-0 z-20 bg-[#000000] border-r border-white/[0.05]" style="font-family: 'Inter', sans-serif;">
        <div class="h-24 flex items-center px-8 border-b border-white/[0.05]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-b from-[#f97316] to-[#ea580c] rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-[0_0_20px_rgba(249,115,22,0.3)] ring-1 ring-white/10" style="font-family: 'Plus Jakarta Sans', sans-serif;">MD</div>
                <div>
                    <span class="font-bold text-[19px] tracking-tight text-white leading-none block" style="font-family: 'Plus Jakarta Sans', sans-serif;">Admin Panel</span>
                </div>
            </div>
        </div>
        <div class="flex-1 overflow-y-auto py-8 px-5 space-y-1.5 text-[14px] tracking-wide">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs($item['route']) ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
                    <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                </a>
            @endforeach
            @if(count($spkItems) > 0)
            <div class="pt-6 mt-6 border-t border-white/[0.05]">
                <p class="px-4 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Algoritma &amp; Analisis</p>
                @foreach($spkItems as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs($item['route']) ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
            @endif
        </div>
        <div class="p-5 border-t border-white/[0.05]">
            <form action="{{ route('admin.logout') }}" method="POST">@csrf<button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3 text-zinc-500 font-medium hover:bg-red-500/10 hover:text-red-400 hover:border-red-500/20 border border-transparent rounded-xl transition-all"><i class="fa-solid fa-power-off"></i> Akhiri Sesi</button></form>
        </div>
    </aside>
@endif
