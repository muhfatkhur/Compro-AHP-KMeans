<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Bengkel Mas Das</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #000000; 
        }
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        ::-webkit-scrollbar { width: 2px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 10px; }

        body { animation: enterPage 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes enterPage { 0% { opacity: 0; transform: scale(0.98); } 100% { opacity: 1; transform: scale(1); } }
        body.page-leaving { opacity: 0; transform: scale(0.98); transition: all 0.4s ease; }

        .ultra-card {
            background: #09090b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .ultra-card:hover {
            border-color: rgba(249, 115, 22, 0.2);
            box-shadow: 0 10px 40px -10px rgba(249, 115, 22, 0.1);
            transform: translateY(-2px);
        }

        .glow-text {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-zinc-400">

    @include('admin.sidebar')

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[300px] bg-orange-500/10 blur-[150px] rounded-full pointer-events-none z-0"></div>

        <header class="pt-10 px-10 pb-6 flex justify-between items-end flex-shrink-0 relative z-10 border-b border-white/[0.02] bg-transparent">
            <div class="fade-right" data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight glow-text">Dashboard</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium flex items-center gap-2">
                    Sistem SPK aktif. Mengawasi <span class="text-white">{{ $totalPelanggan }} Entitas</span>
                </p>
            </div>
            <div class="fade-left" data-aos="fade-left" data-aos-duration="800">
                <p class="text-xs font-jakarta font-semibold text-zinc-500 uppercase tracking-widest">{{ date('l, d F Y') }}</p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto px-10 pb-12 pt-8 relative z-10">
            
            @if(isset($kuesionerBelumDiproses) && $kuesionerBelumDiproses > 0)
            <div data-aos="zoom-in" class="mb-8 bg-gradient-to-r from-[#09090b] to-[#1a0f00] border border-orange-500/20 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between shadow-[0_0_30px_rgba(249,115,22,0.05)]">
                <div class="flex items-center gap-5">
                    <div class="w-12 h-12 rounded-full border border-orange-500/30 text-orange-500 flex items-center justify-center text-xl shadow-[inset_0_0_15px_rgba(249,115,22,0.2)]">
                        <i class="fa-solid fa-microchip"></i>
                    </div>
                    <div>
                        <h4 class="font-jakarta font-bold text-white text-base">Komputasi SPK Tertunda</h4>
                        <p class="text-sm text-zinc-400 mt-0.5">Terdapat <span class="text-orange-400 font-bold">{{ $kuesionerBelumDiproses }} kuesioner baru</span>. Segera jalankan algoritma K-Means.</p>
                    </div>
                </div>
                <a href="{{ route('admin.kmeans') }}" class="mt-4 md:mt-0 bg-white hover:bg-zinc-200 text-black px-6 py-2.5 rounded-full text-sm font-bold transition-all shadow-[0_0_15px_rgba(255,255,255,0.2)]">
                    Jalankan Engine <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                
                <div data-aos="fade-up" data-aos-delay="100" class="ultra-card p-6 relative group">
                    <div class="flex items-center justify-between mb-8">
                        <p class="text-sm font-semibold text-zinc-500">Pelanggan</p>
                        <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-zinc-400 group-hover:text-orange-400 transition-colors">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <h3 class="font-jakarta text-4xl font-semibold text-white tracking-tight">{{ $totalPelanggan }}</h3>
                        <span class="text-[11px] font-bold text-emerald-400 bg-emerald-400/10 px-2 py-0.5 rounded flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> {{ $pelangganBaru }}</span>
                    </div>
                </div>
                
                <div data-aos="fade-up" data-aos-delay="200" class="ultra-card p-6 relative group">
                    <div class="flex items-center justify-between mb-8">
                        <p class="text-sm font-semibold text-zinc-500">Tiket Konsultasi</p>
                        <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-zinc-400 group-hover:text-orange-400 transition-colors">
                            <i class="fa-solid fa-ticket text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <h3 class="font-jakarta text-4xl font-semibold text-white tracking-tight">{{ $tiketMasuk }}</h3>
                        @if($tiketPending > 0)
                            <span class="text-[11px] font-bold text-rose-400 bg-rose-400/10 px-2 py-0.5 rounded animate-pulse">{{ $tiketPending }} pending</span>
                        @else
                            <span class="text-[11px] font-bold text-emerald-400 bg-emerald-400/10 px-2 py-0.5 rounded">Aman</span>
                        @endif
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="ultra-card p-6 relative group">
                    <div class="flex items-center justify-between mb-8">
                        <p class="text-sm font-semibold text-zinc-500">Data Kuesioner</p>
                        <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-zinc-400 group-hover:text-orange-400 transition-colors">
                            <i class="fa-solid fa-clipboard-check text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <h3 class="font-jakarta text-4xl font-semibold text-white tracking-tight">{{ $totalKuesioner }}</h3>
                        <span class="text-[11px] font-bold text-emerald-400 bg-emerald-400/10 px-2 py-0.5 rounded flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> {{ $kuesionerBaru }}</span>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="400" class="ultra-card p-6 relative group">
                    <div class="flex items-center justify-between mb-8">
                        <p class="text-sm font-semibold text-zinc-500">Katalog Sistem</p>
                        <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-zinc-400 group-hover:text-orange-400 transition-colors">
                            <i class="fa-solid fa-box-open text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <h3 class="font-jakarta text-4xl font-semibold text-white tracking-tight">{{ $totalProduk }}</h3>
                        <span class="text-[11px] font-bold text-zinc-500 bg-white/5 px-2 py-0.5 rounded">Aktif</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
                
                <div data-aos="fade-right" data-aos-offset="50" class="ultra-card p-8 lg:col-span-2 flex flex-col">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h3 class="font-jakarta font-semibold text-white text-lg tracking-wide">Volume Interaksi Kuesioner</h3>
                            <p class="text-sm text-zinc-500 mt-1">Akumulasi data masuk sepanjang tahun</p>
                        </div>
                    </div>
                    <div class="flex-1 min-h-[250px] relative w-full">
                        <canvas id="chartBulan"></canvas>
                    </div>
                </div>

                <div data-aos="fade-left" data-aos-offset="50" class="ultra-card p-8 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-jakarta font-semibold text-white text-lg tracking-wide">Distribusi Trafik</h3>
                            <p class="text-sm text-zinc-500 mt-1">Sumber pengunjung bengkel</p>
                        </div>
                    </div>
                    <div class="flex-1 min-h-[200px] relative w-full flex items-center justify-center">
                        <canvas id="chartSumber"></canvas>
                    </div>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-offset="50" class="mt-6 ultra-card overflow-hidden">
                <div class="p-8 flex justify-between items-center border-b border-white/[0.05]">
                    <div>
                        <h3 class="font-jakarta font-semibold text-white text-lg tracking-wide">Pesan Front-End Terbaru</h3>
                    </div>
                    <a href="{{ route('admin.konsultasi') }}" class="text-xs font-bold text-orange-500 hover:text-orange-400 uppercase tracking-widest transition-colors">
                        Lihat Semua
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y divide-white/[0.02]">
                            @forelse($pesanTerbaru as $psn)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-8 w-16">
                                    <div class="w-10 h-10 rounded-full bg-white/5 text-zinc-400 flex items-center justify-center font-bold font-jakarta text-sm border border-white/5 group-hover:border-orange-500/30 group-hover:text-orange-400 transition-colors">
                                        {{ substr($psn->nama, 0, 1) }}
                                    </div>
                                </td>
                                <td class="py-5 px-4 w-64">
                                    <div class="font-medium text-white">{{ $psn->nama }}</div>
                                    <div class="text-[11px] font-medium text-zinc-600 mt-1 tracking-wide">
                                        {{ $psn->created_at ? date('d M Y - H:i', strtotime($psn->created_at)) : '-' }}
                                    </div>
                                </td>
                                <td class="py-5 px-4 w-48">
                                    <span class="text-zinc-300 text-[11px] border border-white/10 px-3 py-1 rounded-full">
                                        {{ $psn->topik }}
                                    </span>
                                </td>
                                <td class="py-5 px-8">
                                    <p class="text-sm text-zinc-500 truncate max-w-md">
                                        {{ $psn->pesan }}
                                    </p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-16 text-center">
                                    <p class="text-zinc-600 font-medium">Belum ada aktivitas pesan tercatat.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 10 });

        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('aside a[href]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetUrl = this.href;
                    if (targetUrl && !targetUrl.includes('#')) {
                        e.preventDefault(); 
                        document.body.classList.add('page-leaving'); 
                        setTimeout(() => { window.location.href = targetUrl; }, 400);
                    }
                });
            });
        });

        Chart.defaults.font.family = 'Inter';
        Chart.defaults.color = '#52525b';

        const ctxSumber = document.getElementById('chartSumber').getContext('2d');
        new Chart(ctxSumber, {
            type: 'doughnut',
            data: {
                labels: @json($labelSumber),
                datasets: [{
                    data: @json($dataSumber),
                    backgroundColor: ['#f97316', '#fbbf24', '#f43f5e', '#10b981', '#6366f1'],
                    borderWidth: 2,
                    borderColor: '#09090b',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '85%',
                plugins: {
                    legend: { 
                        position: 'bottom', 
                        labels: { padding: 20, usePointStyle: true, pointStyle: 'circle', font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }, color: '#a1a1aa' } 
                    }
                }
            }
        });

        const ctxBulan = document.getElementById('chartBulan').getContext('2d');
        const gradientBar = ctxBulan.createLinearGradient(0, 0, 0, 300);
        gradientBar.addColorStop(0, 'rgba(249, 115, 22, 0.8)'); 
        gradientBar.addColorStop(1, 'rgba(249, 115, 22, 0.05)'); 

        new Chart(ctxBulan, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Kuesioner',
                    data: @json($dataKuesionerBulanan),
                    backgroundColor: gradientBar,
                    borderColor: '#f97316',
                    borderWidth: 2,
                    pointBackgroundColor: '#09090b',
                    pointBorderColor: '#f97316',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#ffffff',
                        titleColor: '#09090b',
                        bodyColor: '#09090b',
                        padding: 12,
                        titleFont: { family: 'Plus Jakarta Sans', size: 13, weight: '700' },
                        bodyFont: { family: 'Inter', size: 12, weight: '500' },
                        cornerRadius: 8,
                        displayColors: false,
                        borderColor: 'rgba(0,0,0,0.1)',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.03)', drawBorder: false },
                        border: { display: false },
                        ticks: { stepSize: 1, padding: 10, font: { weight: '500' } }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        border: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', weight: '600', size: 11 }, padding: 10 }
                    }
                }
            }
        });
    </script>
</body>
</html>