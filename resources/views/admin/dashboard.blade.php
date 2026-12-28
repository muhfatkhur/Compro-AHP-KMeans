<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Bengkel Mas Das Balai Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Geist', sans-serif; background-color: #f7f6f2; color: #111110; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, .font-display { font-family: 'Outfit', sans-serif; }
        .font-mono-spec { font-family: 'Geist Mono', monospace; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #d4d2c9; border-radius: 9999px; }
    </style>
</head>
<body class="flex min-h-screen lg:h-screen lg:overflow-hidden selection:bg-[#e24e10] selection:text-white">

    @include('admin.sidebar', ['theme' => 'dark-rail'])

    <main class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">
        <!-- Crisp Workspace Header -->
        <header class="bg-white border-b border-[#dfddd6] px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4 flex-shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar()" aria-label="Buka menu" class="lg:hidden w-9 h-9 border border-[#dfddd6] bg-[#f7f6f2] flex items-center justify-center">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-extrabold text-[#111110] tracking-tight truncate">Dashboard</h1>
                    <p class="font-mono-spec text-[11px] text-[#52524e] uppercase tracking-wider truncate">{{ date('d M Y') }} &bull; {{ Auth::user()->name ?? 'Admin' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-shrink-0">
                <a href="{{ route('admin.konsultasi') }}" class="hidden sm:inline-flex items-center gap-2 border border-[#dfddd6] hover:border-[#111110] text-[#111110] px-3.5 py-2 rounded-sm text-xs font-bold transition-colors">
                    Pesan Masuk
                </a>
                <a href="{{ route('admin.produk') }}" class="bg-[#e24e10] hover:bg-[#c23e08] text-white px-4 py-2 rounded-sm text-xs font-bold transition-colors">
                    + Tambah Produk
                </a>
            </div>
        </header>

        <!-- Scrollable Workspace Body -->
        <div class="flex-1 lg:overflow-y-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">

            <!-- Hard-Ruled KPI Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 bg-white border border-[#dfddd6] divide-x divide-y lg:divide-y-0 divide-[#dfddd6]">
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#52524e] uppercase tracking-widest">Total Pelanggan</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="text-3xl font-extrabold text-[#111110] tabular-nums">{{ $totalPelanggan }}</span>
                        <span class="font-mono-spec text-[11px] font-semibold text-emerald-700">+{{ $pelangganBaru }}</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#52524e] uppercase tracking-widest">Tiket Masuk</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="text-3xl font-extrabold text-[#111110] tabular-nums">{{ $tiketMasuk }}</span>
                        <span class="font-mono-spec text-[11px] font-semibold text-[#52524e]">total</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#52524e] uppercase tracking-widest">Menunggu Balasan</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="text-3xl font-extrabold {{ $tiketPending > 0 ? 'text-[#e24e10]' : 'text-[#111110]' }} tabular-nums">{{ $tiketPending }}</span>
                        <span class="font-mono-spec text-[11px] font-semibold {{ $tiketPending > 0 ? 'text-[#e24e10]' : 'text-emerald-700' }}">{{ $tiketPending > 0 ? 'perlu aksi' : 'aman' }}</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#52524e] uppercase tracking-widest">Produk Katalog</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="text-3xl font-extrabold text-[#111110] tabular-nums">{{ $totalProduk }}</span>
                        <a href="{{ route('admin.produk') }}" class="font-mono-spec text-[11px] font-semibold text-[#e24e10] hover:underline">kelola &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Main Chart + Ticket Summary Split -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                <div class="xl:col-span-8 bg-white border border-[#dfddd6] p-6">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#eceae3]">
                        <div>
                            <h2 class="font-bold text-[#111110] text-base">Pertumbuhan Pelanggan {{ date('Y') }}</h2>
                            <p class="text-xs text-[#52524e] mt-0.5">Jumlah pendaftaran tercatat per bulan</p>
                        </div>
                        <span class="font-mono-spec text-[11px] font-semibold text-[#e24e10] uppercase tracking-wider">{{ $totalPelanggan }} total</span>
                    </div>
                    <div class="h-[260px] relative w-full">
                        <canvas id="chartBulan"></canvas>
                    </div>
                </div>

                <div class="xl:col-span-4 bg-white border border-[#dfddd6] p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="font-bold text-[#111110] text-base pb-4 border-b border-[#eceae3]">Status Konsultasi</h2>
                        <div class="divide-y divide-[#eceae3] mt-2">
                            <div class="py-4 flex items-center justify-between">
                                <span class="text-sm text-[#52524e]">Menunggu Balasan</span>
                                <span class="font-mono-spec text-lg font-bold text-[#e24e10] tabular-nums">{{ $tiketPending }}</span>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <span class="text-sm text-[#52524e]">Telah Selesai</span>
                                <span class="font-mono-spec text-lg font-bold text-[#111110] tabular-nums">{{ $tiketSelesai }}</span>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <span class="text-sm font-semibold text-[#111110]">Total Keseluruhan</span>
                                <span class="font-mono-spec text-lg font-bold text-[#111110] tabular-nums">{{ $tiketMasuk }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.konsultasi') }}" class="mt-6 w-full py-3 bg-[#111110] hover:bg-[#e24e10] text-white text-xs font-bold uppercase tracking-wider text-center rounded-sm transition-colors">
                        Buka Daftar Pesan &rarr;
                    </a>
                </div>
            </div>

            <!-- Recent Messages Table -->
            <div class="bg-white border border-[#dfddd6] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#dfddd6] flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-[#111110] text-base">Pesan Terbaru dari Website</h2>
                        <p class="text-xs text-[#52524e] mt-0.5">5 pesan terakhir dari formulir kontak</p>
                    </div>
                    <a href="{{ route('admin.konsultasi') }}" class="font-mono-spec text-[11px] font-semibold text-[#e24e10] hover:underline uppercase tracking-wider">Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f7f6f2] border-b border-[#dfddd6] font-mono-spec text-[10px] uppercase tracking-widest text-[#52524e]">
                                <th class="py-3 px-6">Pengirim</th>
                                <th class="py-3 px-4">Topik</th>
                                <th class="py-3 px-4">Pesan</th>
                                <th class="py-3 px-6 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eceae3] text-sm">
                            @forelse($pesanTerbaru as $psn)
                                <tr class="hover:bg-[#f7f6f2]/80 transition-colors">
                                    <td class="py-3.5 px-6 font-bold text-[#111110] whitespace-nowrap">{{ $psn->nama }}</td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="font-mono-spec text-[11px] px-2 py-0.5 border border-[#dfddd6] bg-[#f7f6f2] text-[#111110]">{{ $psn->topik ?? 'Umum' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-[#52524e] truncate max-w-md">{{ $psn->pesan }}</td>
                                    <td class="py-3.5 px-6 text-right font-mono-spec text-xs text-[#52524e] whitespace-nowrap tabular-nums">
                                        {{ $psn->created_at ? date('d M Y, H:i', strtotime($psn->created_at)) : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center font-mono-spec text-xs text-[#7a7972] uppercase tracking-wider">Belum ada pesan masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        const ctx = document.getElementById('chartBulan').getContext('2d');
        const g = ctx.createLinearGradient(0, 0, 0, 260);
        g.addColorStop(0, 'rgba(226, 78, 16, 0.18)');
        g.addColorStop(1, 'rgba(226, 78, 16, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                datasets: [{
                    label: 'Pelanggan Baru',
                    data: @json($dataPelangganBulanan ?? array_fill(0, 12, 0)),
                    backgroundColor: g,
                    borderColor: '#e24e10',
                    borderWidth: 2,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#e24e10',
                    pointBorderWidth: 2,
                    pointRadius: 3.5,
                    pointHoverRadius: 5.5,
                    fill: true,
                    tension: 0.25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#111110', bodyColor: '#ff834d', padding: 10, cornerRadius: 2, displayColors: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#eceae3', drawBorder: false }, border: { display: false }, ticks: { stepSize: 1, font: { family: "'Geist Mono', monospace", size: 11 }, color: '#52524e' } },
                    x: { grid: { display: false, drawBorder: false }, border: { display: false }, ticks: { font: { family: "'Geist Mono', monospace", size: 11 }, color: '#52524e' } }
                }
            }
        });
    </script>
</body>
</html>
