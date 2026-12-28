<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Bengkel Mas Das Balai Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Geist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --font-sans: 'Geist'; }
        body { font-family: var(--font-sans), -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background-color: #1C1917; color: #D6D3D1; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, .font-display { font-family: var(--font-sans), -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #FAFAF9; }
        .font-mono-spec { font-family: 'Geist Mono', monospace; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #44403C; border-radius: 9999px; }
    </style>
</head>
<body class="flex min-h-screen lg:h-screen lg:overflow-hidden selection:bg-[#FC7F0C] selection:text-[#1C1917]">

    @include('admin.sidebar', ['theme' => 'dark-rail'])

    <main class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">
        <!-- Forge Workspace Header -->
        <header class="bg-[#292524] border-b border-[#44403C] px-4 sm:px-6 lg:px-8 h-[78px] flex items-center justify-between gap-4 flex-shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar()" aria-label="Buka menu" class="lg:hidden w-9 h-9 border border-[#44403C] bg-[#1C1917] text-[#FAFAF9] flex items-center justify-center">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-extrabold text-[#FAFAF9] tracking-tight truncate">Dashboard</h1>
                    <p class="font-mono-spec text-[11px] text-[#A8A29E] uppercase tracking-wider truncate">{{ date('d M Y') }} &bull; {{ Auth::user()->name ?? 'Admin' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-shrink-0">
                <a href="{{ route('admin.konsultasi') }}" class="hidden sm:inline-flex items-center gap-2 border border-[#44403C] bg-[#1C1917] hover:border-[#FC7F0C] hover:text-[#FC7F0C] text-[#FAFAF9] px-3.5 py-2 rounded-sm text-xs font-bold transition-colors">
                    Pesan Masuk
                </a>
                <a href="{{ route('admin.produk') }}" class="bg-[#FC7F0C] hover:bg-[#E26E04] text-[#1C1917] px-4 py-2 rounded-sm text-xs font-extrabold transition-colors">
                    + Tambah Produk
                </a>
            </div>
        </header>

        <!-- Scrollable Workspace Body -->
        <div class="flex-1 lg:overflow-y-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">

            <!-- Hard-Ruled Forge KPI Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 bg-[#292524] border border-[#44403C] divide-x divide-y lg:divide-y-0 divide-[#44403C]">
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#A8A29E] uppercase tracking-widest">Total Pelanggan</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="font-display text-3xl font-extrabold text-[#FAFAF9] tabular-nums">{{ $totalPelanggan }}</span>
                        <span class="font-mono-spec text-[11px] font-semibold text-emerald-400">+{{ $pelangganBaru }}</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#A8A29E] uppercase tracking-widest">Tiket Masuk</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="font-display text-3xl font-extrabold text-[#FAFAF9] tabular-nums">{{ $tiketMasuk }}</span>
                        <span class="font-mono-spec text-[11px] font-semibold text-[#A8A29E]">total</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#A8A29E] uppercase tracking-widest">Menunggu Balasan</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="font-display text-3xl font-extrabold {{ $tiketPending > 0 ? 'text-[#FC7F0C]' : 'text-[#FAFAF9]' }} tabular-nums">{{ $tiketPending }}</span>
                        <span class="font-mono-spec text-[11px] font-semibold {{ $tiketPending > 0 ? 'text-[#FC7F0C]' : 'text-emerald-400' }}">{{ $tiketPending > 0 ? 'perlu aksi' : 'aman' }}</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="font-mono-spec text-[10px] font-semibold text-[#A8A29E] uppercase tracking-widest">Produk Katalog</p>
                    <div class="flex items-baseline justify-between gap-2 mt-3">
                        <span class="font-display text-3xl font-extrabold text-[#FAFAF9] tabular-nums">{{ $totalProduk }}</span>
                        <a href="{{ route('admin.produk') }}" class="font-mono-spec text-[11px] font-semibold text-[#FC7F0C] hover:underline">kelola &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Main Chart + Ticket Summary Split -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                <div class="xl:col-span-8 bg-[#292524] border border-[#44403C] p-6">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#44403C]">
                        <div>
                            <h2 class="font-bold text-[#FAFAF9] text-base">Pertumbuhan Pelanggan {{ date('Y') }}</h2>
                            <p class="text-xs text-[#A8A29E] mt-0.5">Jumlah pendaftaran tercatat per bulan</p>
                        </div>
                        <span class="font-mono-spec text-[11px] font-semibold text-[#FC7F0C] uppercase tracking-wider">{{ $totalPelanggan }} total</span>
                    </div>
                    <div class="h-[260px] relative w-full">
                        <canvas id="chartBulan"></canvas>
                    </div>
                </div>

                <div class="xl:col-span-4 bg-[#292524] border border-[#44403C] p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="font-bold text-[#FAFAF9] text-base pb-4 border-b border-[#44403C]">Status Konsultasi</h2>
                        <div class="divide-y divide-[#44403C] mt-2">
                            <div class="py-4 flex items-center justify-between">
                                <span class="text-sm text-[#D6D3D1]">Menunggu Balasan</span>
                                <span class="font-mono-spec text-lg font-bold text-[#FC7F0C] tabular-nums">{{ $tiketPending }}</span>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <span class="text-sm text-[#D6D3D1]">Telah Selesai</span>
                                <span class="font-mono-spec text-lg font-bold text-emerald-400 tabular-nums">{{ $tiketSelesai }}</span>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <span class="text-sm font-semibold text-[#FAFAF9]">Total Keseluruhan</span>
                                <span class="font-mono-spec text-lg font-bold text-[#FAFAF9] tabular-nums">{{ $tiketMasuk }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.konsultasi') }}" class="mt-6 w-full py-3 bg-[#FC7F0C] hover:bg-[#E26E04] text-[#1C1917] text-xs font-extrabold uppercase tracking-wider text-center rounded-sm transition-colors">
                        Buka Daftar Pesan &rarr;
                    </a>
                </div>
            </div>

            <!-- Recent Messages Table -->
            <div class="bg-[#292524] border border-[#44403C] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#44403C] flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-[#FAFAF9] text-base">Pesan Terbaru dari Website</h2>
                        <p class="text-xs text-[#A8A29E] mt-0.5">5 pesan terakhir dari formulir kontak</p>
                    </div>
                    <a href="{{ route('admin.konsultasi') }}" class="font-mono-spec text-[11px] font-semibold text-[#FC7F0C] hover:underline uppercase tracking-wider">Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#1C1917] border-b border-[#44403C] font-mono-spec text-[10px] uppercase tracking-widest text-[#A8A29E]">
                                <th class="py-3 px-6">Pengirim</th>
                                <th class="py-3 px-4">Topik</th>
                                <th class="py-3 px-4">Pesan</th>
                                <th class="py-3 px-6 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#44403C]/70 text-sm">
                            @forelse($pesanTerbaru as $psn)
                                <tr class="hover:bg-[#1C1917]/60 transition-colors">
                                    <td class="py-3.5 px-6 font-bold text-[#FAFAF9] whitespace-nowrap">{{ $psn->nama }}</td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="font-mono-spec text-[11px] px-2 py-0.5 border border-[#44403C] bg-[#1C1917] text-[#FC7F0C]">{{ $psn->topik ?? 'Umum' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-[#D6D3D1] truncate max-w-md">{{ $psn->pesan }}</td>
                                    <td class="py-3.5 px-6 text-right font-mono-spec text-xs text-[#A8A29E] whitespace-nowrap tabular-nums">
                                        {{ $psn->created_at ? date('d M Y, H:i', strtotime($psn->created_at)) : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center font-mono-spec text-xs text-[#A8A29E] uppercase tracking-wider">Belum ada pesan masuk.</td>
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
        g.addColorStop(0, 'rgba(252, 127, 12, 0.28)');
        g.addColorStop(1, 'rgba(252, 127, 12, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                datasets: [{
                    label: 'Pelanggan Baru',
                    data: @json($dataPelangganBulanan ?? array_fill(0, 12, 0)),
                    backgroundColor: g,
                    borderColor: '#FC7F0C',
                    borderWidth: 2,
                    pointBackgroundColor: '#292524',
                    pointBorderColor: '#FC7F0C',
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
                    tooltip: { backgroundColor: '#141210', titleColor: '#FAFAF9', bodyColor: '#FC7F0C', borderColor: '#44403C', borderWidth: 1, padding: 10, cornerRadius: 2, displayColors: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#44403C', drawBorder: false }, border: { display: false }, ticks: { stepSize: 1, font: { family: "'Geist Mono', monospace", size: 11 }, color: '#A8A29E' } },
                    x: { grid: { display: false, drawBorder: false }, border: { display: false }, ticks: { font: { family: "'Geist Mono', monospace", size: 11 }, color: '#A8A29E' } }
                }
            }
        });
    </script>
</body>
</html>
