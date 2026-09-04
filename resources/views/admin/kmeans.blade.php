<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engine K-Means </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #09090b; 
        }
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        ::-webkit-scrollbar { width: 4px; }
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
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-zinc-400 relative">

    @include('admin.sidebar')

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative z-10">
        <div class="absolute top-0 right-1/4 w-[600px] h-[300px] bg-orange-500/10 blur-[150px] rounded-full pointer-events-none z-0"></div>

        <header class="pt-10 px-10 pb-6 flex justify-between items-end flex-shrink-0 relative z-10 border-b border-white/[0.02] bg-transparent">
            <div data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight">Analisis K-Means</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium">Visualisasi dan segmentasi profil pelanggan berdasarkan matriks kuesioner.</p>
            </div>
            <div data-aos="fade-left" data-aos-duration="800" class="flex items-center gap-4">
                @if(count($dataKuesioner) > 0)
                <form action="{{ route('admin.kmeans.hitung') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-[0_0_20px_rgba(249,115,22,0.4)] transition-all flex items-center gap-2 transform hover:scale-105 border border-orange-400/50">
                        <i class="fa-solid fa-wand-magic-sparkles animate-pulse"></i> Jalankan Engine K-Means
                    </button>
                </form>
                @else
                <button type="button" class="bg-white/5 text-zinc-500 px-6 py-2.5 rounded-full text-sm font-bold border border-white/10 cursor-not-allowed flex items-center gap-2" disabled>
                    <i class="fa-solid fa-ban"></i> Data Kosong
                </button>
                @endif
            </div>
        </header>

        <div class="flex-1 overflow-y-auto px-10 pb-10 mt-6 relative z-10">
            
            @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl flex items-center gap-3 font-jakarta font-semibold shadow-lg transition-all">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 bg-rose-500/10 border border-rose-500/20 text-rose-400 px-6 py-4 rounded-xl flex items-center gap-3 font-jakarta font-semibold shadow-lg transition-all">
                <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
            </div>
            @endif

            @if($dataKuesioner->whereNotNull('cluster')->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6" data-aos="fade-up">
                <div class="ultra-card p-6 flex flex-col items-center justify-center">
                    <h3 class="text-white font-jakarta font-bold text-lg mb-6 w-full text-left">Distribusi Segmen</h3>
                    <div class="w-48 h-48 relative">
                        <canvas id="clusterChart"></canvas>
                    </div>
                </div>
                <div class="md:col-span-2 ultra-card p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <h3 class="text-white font-jakarta font-bold text-lg mb-2 col-span-full">Profil Pelanggan</h3>
                    
                    <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4 flex flex-col justify-between">
                        <div>
                            <div class="text-emerald-400 font-bold mb-1"><i class="fa-solid fa-crown mr-2"></i>Sultan (C1)</div>
                            <p class="text-xs text-zinc-400 leading-relaxed">Pelanggan loyal dengan frekuensi tinggi dan tingkat pengeluaran besar.</p>
                        </div>
                        <div class="mt-4 text-2xl font-bold text-white">{{ $clusterCounts['Sultan'] ?? 0 }} <span class="text-sm text-zinc-500 font-normal">Orang</span></div>
                    </div>

                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-4 flex flex-col justify-between">
                        <div>
                            <div class="text-blue-400 font-bold mb-1"><i class="fa-solid fa-users mr-2"></i>Standar (C2)</div>
                            <p class="text-xs text-zinc-400 leading-relaxed">Pelanggan dengan intensitas wajar dan tingkat kepuasan rata-rata.</p>
                        </div>
                        <div class="mt-4 text-2xl font-bold text-white">{{ $clusterCounts['Standar'] ?? 0 }} <span class="text-sm text-zinc-500 font-normal">Orang</span></div>
                    </div>

                    <div class="bg-rose-500/10 border border-rose-500/20 rounded-xl p-4 flex flex-col justify-between">
                        <div>
                            <div class="text-rose-400 font-bold mb-1"><i class="fa-solid fa-triangle-exclamation mr-2"></i>Kritis (C3)</div>
                            <p class="text-xs text-zinc-400 leading-relaxed">Pelanggan pasif dengan pengeluaran minim atau butuh atensi layanan.</p>
                        </div>
                        <div class="mt-4 text-2xl font-bold text-white">{{ $clusterCounts['Kritis'] ?? 0 }} <span class="text-sm text-zinc-500 font-normal">Orang</span></div>
                    </div>
                </div>
            </div>
            @endif

            <div data-aos="fade-up" data-aos-delay="100" class="ultra-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.02] border-b border-white/[0.05]">
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-16 text-center">ID</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-48">Identitas Responden</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Frek. Servis</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Rata Biaya</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Kepuasan</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Sumber Info</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center">Layanan Fav</th>
                                <th class="py-5 px-4 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center w-36">Status Segmen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.02]">
                            
                            @forelse($dataKuesioner as $index => $k)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-4 text-sm font-medium text-zinc-500 text-center">#{{ $k->id }}</td>
                                <td class="py-5 px-4">
                                    <div class="font-bold text-white text-base tracking-wide">{{ $k->nama_lengkap }}</div>
                                    <div class="text-[11px] font-bold text-orange-400 mt-1 uppercase tracking-wider">
                                        <i class="fa-brands fa-whatsapp"></i> {{ $k->no_wa }}
                                    </div>
                                </td>
                                <td class="py-5 px-4 text-center">
                                    <span class="bg-white/5 border border-white/10 text-zinc-300 px-3 py-1.5 rounded-lg text-sm font-bold font-jakarta">{{ $k->frekuensi_servis }}</span>
                                </td>
                                <td class="py-5 px-4 text-center">
                                    <span class="bg-white/5 border border-white/10 text-zinc-300 px-3 py-1.5 rounded-lg text-sm font-bold font-jakarta">{{ $k->rata_pengeluaran }}</span>
                                </td>
                                <td class="py-5 px-4 text-center">
                                    <span class="bg-white/5 border border-white/10 text-zinc-300 px-3 py-1.5 rounded-lg text-sm font-bold font-jakarta">{{ $k->skor_kepuasan }}</span>
                                </td>
                                <td class="py-5 px-4 text-center">
                                    <span class="bg-white/5 border border-white/10 text-zinc-300 px-3 py-1.5 rounded-lg text-sm font-bold font-jakarta">{{ $k->sumber_informasi }}</span>
                                </td>
                                <td class="py-5 px-4 text-center">
                                    <span class="bg-white/5 border border-white/10 text-zinc-300 px-3 py-1.5 rounded-lg text-sm font-bold font-jakarta">{{ $k->jenis_layanan_favorit }}</span>
                                </td>
                                <td class="py-5 px-4 text-center">
                                    @if($k->cluster == 'Sultan')
                                        <span class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-3 py-1.5 rounded-full text-xs font-bold font-jakarta tracking-wide whitespace-nowrap"><i class="fa-solid fa-crown mr-1"></i> Sultan</span>
                                    @elseif($k->cluster == 'Standar')
                                        <span class="bg-blue-500/10 border border-blue-500/20 text-blue-400 px-3 py-1.5 rounded-full text-xs font-bold font-jakarta tracking-wide whitespace-nowrap"><i class="fa-solid fa-users mr-1"></i> Standar</span>
                                    @elseif($k->cluster == 'Kritis')
                                        <span class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-3 py-1.5 rounded-full text-xs font-bold font-jakarta tracking-wide whitespace-nowrap"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Kritis</span>
                                    @else
                                        <span class="bg-white/5 border border-white/10 text-zinc-400 px-3 py-1.5 rounded-full text-xs font-bold font-jakarta tracking-wide whitespace-nowrap"><i class="fa-solid fa-hourglass-half mr-1"></i> Belum</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-20 text-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600 text-2xl border border-white/5">
                                        <i class="fa-solid fa-chart-pie"></i>
                                    </div>
                                    <p class="font-jakarta font-bold text-white text-lg">Matriks Data Kosong</p>
                                    <p class="text-sm text-zinc-500 mt-1">Sistem belum menerima input parameter kuesioner.</p>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
                
                <div class="p-5 border-t border-white/[0.05] flex justify-between items-center text-sm text-zinc-500 bg-white/[0.01]">
                    <span>Total matriks antrean: <b class="text-white font-jakarta">{{ count($dataKuesioner) }}</b> record data</span>
                </div>
            </div>

        </div>
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 20 });

        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('aside a[href]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetUrl = this.href;
                    if (targetUrl && !targetUrl.includes('#') && !this.hasAttribute('onclick')) {
                        e.preventDefault(); 
                        document.body.classList.add('page-leaving'); 
                        setTimeout(() => { window.location.href = targetUrl; }, 300);
                    }
                });
            });

            const ctx = document.getElementById('clusterChart');
            if(ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Sultan (C1)', 'Standar (C2)', 'Kritis (C3)'],
                        datasets: [{
                            data: [{{ $clusterCounts['Sultan'] ?? 0 }}, {{ $clusterCounts['Standar'] ?? 0 }}, {{ $clusterCounts['Kritis'] ?? 0 }}],
                            backgroundColor: ['#34d399', '#60a5fa', '#fb7185'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        cutout: '75%',
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>