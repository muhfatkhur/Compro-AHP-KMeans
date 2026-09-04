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
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
            <i class="fa-solid fa-layer-group w-5 text-center"></i> dashboard
        </a>
        <a href="{{ route('admin.pelanggan') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.pelanggan') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
            <i class="fa-solid fa-users w-5 text-center"></i> Pelanggan
        </a>
        <a href="{{ route('admin.kuesioner') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.kuesioner') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
            <i class="fa-solid fa-clipboard-question w-5 text-center"></i> Kuesioner
        </a>
        <a href="{{ route('admin.konsultasi') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.konsultasi') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
            <i class="fa-solid fa-envelope-open-text w-5 text-center"></i> Pesan Masuk
        </a>
        <a href="{{ route('admin.layanan') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.layanan') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
            <i class="fa-solid fa-screwdriver-wrench w-5 text-center"></i> Master Layanan
        </a>
        <a href="{{ route('admin.produk') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.produk') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
            <i class="fa-solid fa-box-open w-5 text-center"></i> Katalog Produk
        </a>
        
        <div class="pt-6 mt-6 border-t border-white/[0.05]">
            <p class="px-4 text-[10px] font-bold text-zinc-600 uppercase tracking-widest mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Algoritma & Analisis</p>
            <a href="{{ route('admin.kmeans') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.kmeans') ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20 font-semibold shadow-[inset_0_1px_0_rgba(255,255,255,0.1)]' : 'text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i> Engine K-Means
            </a>
            <a href="{{ route('admin.ahp') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-300 text-zinc-500 font-medium hover:bg-white/5 hover:text-zinc-300">
                <i class="fa-solid fa-scale-balanced w-5 text-center"></i> Engine AHP
            </a>
        </div>
    </div>

    <div class="p-5 border-t border-white/[0.05]">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3 text-zinc-500 font-medium hover:bg-red-500/10 hover:text-red-400 hover:border-red-500/20 border border-transparent rounded-xl transition-all">
                <i class="fa-solid fa-power-off"></i> Akhiri Sesi
            </button>
        </form>
    </div>
</aside>