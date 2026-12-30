@php
    $navItems = [
        ['route' => 'admin.dashboard', 'icon' => 'fa-gauge-high', 'label' => 'Dashboard'],
        ['route' => 'admin.kontak', 'icon' => 'fa-inbox', 'label' => 'Pesan Masuk'],
        ['route' => 'admin.konsultasi', 'icon' => 'fa-clock-rotate-left', 'label' => 'Riwayat Tiket'],
        ['route' => 'admin.pelanggan', 'icon' => 'fa-users', 'label' => 'Pelanggan'],
        // [DINONAKTIFKAN] Kuesioner dihilangkan
        // ['route' => 'admin.kuesioner', 'icon' => 'fa-clipboard-question', 'label' => 'Kuesioner'],
        ['route' => 'admin.layanan', 'icon' => 'fa-screwdriver-wrench', 'label' => 'Master Layanan'],
        ['route' => 'admin.produk', 'icon' => 'fa-box-open', 'label' => 'Katalog Produk'],
    ];
    $spkItems = [
        // [DINONAKTIFKAN] Algoritma K-Means & AHP dihilangkan
        // ['route' => 'admin.kmeans', 'icon' => 'fa-chart-pie', 'label' => 'K-Means'],
        // ['route' => 'admin.ahp', 'icon' => 'fa-scale-balanced', 'label' => 'AHP'],
    ];
@endphp

<div id="adminSidebarBackdrop"
     onclick="toggleAdminSidebar(false)"
     aria-hidden="true"
     class="fixed inset-0 bg-ink/55 backdrop-blur-[1px] z-30 lg:hidden"></div>

<aside id="adminSidebar"
       aria-label="Navigasi admin"
       class="fixed lg:static inset-y-0 left-0 w-[256px] h-full flex flex-col flex-shrink-0 z-40 bg-graphite text-[#D6D3D1] border-r border-graphite-line transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out overscroll-contain">
    <div class="h-16 sm:h-[72px] flex items-center justify-between px-4 border-b border-graphite-line flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="keep-light bg-[#FAFAF9] rounded-md px-2.5 py-1.5 inline-flex items-center min-w-0" aria-label="Dashboard Bengkel Mas Das Balai Karya">
            <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Bengkel Mas Das Balai Karya" width="141" height="36" class="h-8 w-auto object-contain">
        </a>
        <button type="button"
                onclick="toggleAdminSidebar(false)"
                aria-label="Tutup menu navigasi"
                class="lg:hidden w-9 h-9 rounded-lg border border-graphite-line text-[#D6D3D1] hover:border-brand hover:text-brand flex items-center justify-center transition-colors shrink-0">
            <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto py-5 px-3 space-y-1 text-sm">
        <p class="px-3 text-[11px] font-medium text-[#A8A29E] mb-2">Menu</p>
        @foreach($navItems as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               @if($active) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $active ? 'bg-brand text-ink font-semibold' : 'text-[#D6D3D1] font-medium hover:bg-graphite-soft hover:text-[#FAFAF9]' }}">
                <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ $active ? 'text-ink' : 'text-[#A8A29E]' }}" aria-hidden="true"></i>
                <span class="truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach

        @if(count($spkItems) > 0)
            <div class="pt-5 mt-5 border-t border-graphite-line">
                <p class="px-3 text-[11px] font-medium text-[#A8A29E] mb-2">Analisis</p>
                @foreach($spkItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $active ? 'bg-brand text-ink font-semibold' : 'text-[#D6D3D1] font-medium hover:bg-graphite-soft hover:text-[#FAFAF9]' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ $active ? 'text-ink' : 'text-[#A8A29E]' }}" aria-hidden="true"></i>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </nav>

    <div class="p-3.5 border-t border-graphite-line space-y-2 flex-shrink-0">
        <a href="{{ route('beranda') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="w-full h-10 flex items-center justify-center gap-2 px-3 rounded-lg bg-graphite-soft hover:border-brand hover:text-brand text-[#FAFAF9] text-xs font-semibold border border-graphite-line transition-colors">
            <i class="fa-solid fa-arrow-up-right-from-square text-[11px]" aria-hidden="true"></i>
            <span>Lihat Website</span>
        </a>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full h-10 flex items-center justify-center gap-2 px-3 rounded-lg text-[#FCA5A5] hover:bg-red-500/15 hover:text-red-200 text-xs font-semibold transition-colors">
                <i class="fa-solid fa-right-from-bracket text-[11px]" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
