<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engine AHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #000000; 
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
        <div class="absolute top-0 right-1/4 w-[600px] h-[300px] bg-indigo-500/10 blur-[150px] rounded-full pointer-events-none z-0"></div>

        <header class="pt-10 px-10 pb-6 flex justify-between items-end flex-shrink-0 relative z-10 border-b border-white/[0.02] bg-transparent">
            <div data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl font-extrabold font-jakarta text-white tracking-tight">Perhitungan AHP</h2>
                <p class="text-zinc-500 text-sm mt-1.5 font-medium">Sistem Pendukung Keputusan menggunakan matriks perbandingan berpasangan (Analytical Hierarchy Process).</p>
            </div>
            <div data-aos="fade-left" data-aos-duration="800" class="flex items-center gap-4">
                @if(count($dataAhp) > 0)
                <form action="{{ route('admin.ahp.hitung') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-[0_0_20px_rgba(99,102,241,0.4)] transition-all flex items-center gap-2 transform hover:scale-105 border border-indigo-400/50">
                        <i class="fa-solid fa-scale-balanced animate-pulse"></i> Kalkulasi Matriks AHP
                    </button>
                </form>
                @else
                <button type="button" class="bg-white/5 text-zinc-500 px-6 py-2.5 rounded-full text-sm font-bold border border-white/10 cursor-not-allowed flex items-center gap-2" disabled>
                    <i class="fa-solid fa-ban"></i> Data Alternatif Kosong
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

            <div data-aos="fade-up" class="ultra-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/[0.02] border-b border-white/[0.05]">
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-16 text-center">Rank</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest w-56">Alternatif (Pelanggan)</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest text-center w-32">Skor AHP</th>
                                <th class="py-5 px-6 font-jakarta text-zinc-300 font-bold text-xs uppercase tracking-widest">Rekomendasi Tindakan Keputusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.02]">
                            
                            @forelse($dataAhp as $index => $a)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="py-5 px-6 text-sm font-medium text-zinc-500 text-center">
                                    @if($a->skor_ahp && $index == 0)
                                        <i class="fa-solid fa-crown text-yellow-500 text-lg drop-shadow-[0_0_10px_rgba(234,179,8,0.5)]"></i>
                                    @else
                                        #{{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="py-5 px-6">
                                    <div class="font-bold text-white text-base tracking-wide">{{ $a->nama_lengkap }}</div>
                                    <div class="text-[11px] font-bold text-orange-400 mt-1 uppercase tracking-wider">
                                        <i class="fa-brands fa-whatsapp"></i> {{ $a->no_wa }}
                                    </div>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    @if($a->skor_ahp)
                                        <div class="flex flex-col items-center">
                                            <span class="text-xl font-black font-jakarta text-white tracking-tight">{{ number_format($a->skor_ahp, 3) }}</span>
                                            <div class="flex gap-2 mt-1">
                                                <span class="text-[9px] font-bold text-zinc-500" title="Frekuensi Servis">F:{{ $a->frekuensi_servis }}</span>
                                                <span class="text-[9px] font-bold text-zinc-500" title="Rata Biaya">B:{{ $a->rata_pengeluaran }}</span>
                                                <span class="text-[9px] font-bold text-zinc-500" title="Kepuasan">K:{{ $a->skor_kepuasan }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <span class="bg-white/5 border border-white/10 text-zinc-500 px-3 py-1.5 rounded-full text-xs font-bold font-jakarta tracking-wide">
                                            Menunggu Hitung
                                        </span>
                                    @endif
                                </td>
                                <td class="py-5 px-6">
                                    @if(isset($a->status_ahp))
                                        <div class="bg-{{ $a->warna }}-500/10 border border-{{ $a->warna }}-500/20 p-4 rounded-xl">
                                            <div class="flex items-center gap-2 mb-2">
                                                <div class="w-2 h-2 rounded-full bg-{{ $a->warna }}-500 animate-pulse"></div>
                                                <span class="text-xs font-bold text-{{ $a->warna }}-400 uppercase tracking-widest">{{ $a->status_ahp }}</span>
                                            </div>
                                            <p class="text-sm text-zinc-300 font-medium leading-relaxed">
                                                {{ $a->tindakan }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="text-sm text-zinc-600 font-medium italic">Silakan kalkulasi matriks AHP terlebih dahulu untuk memunculkan rekomendasi.</div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-20 text-center">
                                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4 text-zinc-600 text-2xl border border-white/5">
                                        <i class="fa-solid fa-scale-balanced"></i>
                                    </div>
                                    <p class="font-jakarta font-bold text-white text-lg">Alternatif Kosong</p>
                                    <p class="text-sm text-zinc-500 mt-1">Sistem belum menerima input data kuesioner untuk diproses AHP.</p>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
                
                <div class="p-5 border-t border-white/[0.05] flex justify-between items-center text-sm text-zinc-500 bg-white/[0.01]">
                    <span>Total alternatif dievaluasi: <b class="text-white font-jakarta">{{ count($dataAhp) }}</b> data</span>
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
        });
    </script>
</body>
</html>