<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kustomer | Bengkel Mas Das</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- GSAP for Smooth Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .glass-panel { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(15, 23, 42, 0.05); }
        
        /* Hilangin scrollbar jelek di modal */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="text-slate-800 antialiased h-screen flex overflow-hidden relative">

    <aside class="w-64 bg-slate-900 text-white flex flex-col hidden md:flex z-20">
        <div class="h-20 flex items-center justify-center border-b border-slate-800 px-6">
            <h1 class="text-lg font-bold tracking-tight">BENGKEL MAS DAS</h1>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-indigo-600 rounded-lg text-sm font-semibold transition-colors">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 rounded-lg text-sm font-medium text-slate-300 hover:text-white transition-colors">
                <i class="fa-solid fa-house"></i> Halaman Depan
            </a>
        </nav>
        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('customer.logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 px-4 py-3 hover:bg-red-500/10 hover:text-red-400 rounded-lg text-sm font-medium text-slate-400 transition-colors">
                    <i class="fa-solid fa-power-off"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative z-10">
        <header class="h-20 glass-panel flex items-center justify-between px-8 sticky top-0 z-30">
            <div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Portal Layanan</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold shadow-sm">
                    {{ substr(Auth::guard('pelanggan')->user()->nama_lengkap, 0, 1) }}
                </div>
                <div class="hidden md:block">
                    <p class="text-sm font-bold text-slate-900">{{ Auth::guard('pelanggan')->user()->nama_lengkap }}</p>
                    <p class="text-xs text-slate-500 font-medium">{{ Auth::guard('pelanggan')->user()->no_wa }}</p>
                </div>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto w-full">
            
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl mb-8 text-sm font-semibold flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-1">Total Tiket</p>
                        <h3 class="text-3xl font-extrabold text-slate-900">{{ $totalTiket }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center text-2xl text-slate-400">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-1">Dalam Proses</p>
                        <h3 class="text-3xl font-extrabold text-indigo-600">{{ $tiketPending }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-indigo-50 rounded-full flex items-center justify-center text-2xl text-indigo-500">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-1">Telah Selesai</p>
                        <h3 class="text-3xl font-extrabold text-emerald-600">{{ $tiketSelesai }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center text-2xl text-emerald-500">
                        <i class="fa-solid fa-check-double"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                <div class="xl:col-span-1">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="font-extrabold text-slate-900">Buat Tiket Konsultasi</h3>
                            <p class="text-xs text-slate-500 font-medium mt-1">Jelaskan kendala mesin Anda.</p>
                        </div>
                        <form action="{{ route('customer.konsultasi.submit') }}" method="POST" class="p-6 space-y-5">
                            @csrf
                            <div>
                                <label class="block text-sm font-bold text-slate-900 mb-2">Judul Kendala</label>
                                <input type="text" name="judul_kendala" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none transition-all" placeholder="Misal: Mesin giling macet total">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-900 mb-2">Detail Keluhan</label>
                                <textarea name="pesan_pelanggan" rows="4" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none transition-all resize-none" placeholder="Ceritakan secara detail kapan dan bagaimana mesin Anda bermasalah..."></textarea>
                            </div>
                            <button type="submit" class="w-full py-3.5 bg-slate-900 text-white hover:bg-slate-800 rounded-lg font-bold text-sm tracking-wide transition-all shadow-md">
                                Kirim 
                            </button>
                        </form>
                    </div>
                </div>

                <div class="xl:col-span-2">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                            <div>
                                <h3 class="font-extrabold text-slate-900">Riwayat Tiket & Balasan</h3>
                                <p class="text-xs text-slate-500 font-medium mt-1">Pantau status penanganan mesin Anda.</p>
                            </div>
                        </div>
                        <div class="p-6 space-y-6">
                            @forelse($dataKonsultasi as $tiket)
                                <div class="border border-slate-100 rounded-xl p-5 bg-slate-50 hover:border-slate-200 transition-colors">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <span class="text-xs font-bold text-slate-400 font-mono">{{ $tiket->kode_tiket }}</span>
                                            <h4 class="font-bold text-slate-900 text-lg mt-1">{{ $tiket->judul_kendala }}</h4>
                                        </div>
                                        @if($tiket->status == 'pending')
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-md text-xs font-bold">Menunggu</span>
                                        @elseif($tiket->status == 'dibalas')
                                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-md text-xs font-bold">Dibalas Admin</span>
                                        @else
                                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md text-xs font-bold">Selesai</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-600 mb-4">{{ $tiket->pesan_pelanggan }}</p>
                                    
                                    @if($tiket->balasan_admin)
                                        <div class="bg-white p-4 rounded-lg border border-slate-100 border-l-4 border-l-indigo-500 relative">
                                            <div class="absolute -top-3 left-4 bg-white px-2 text-xs font-bold text-indigo-600 flex items-center gap-1">
                                                <i class="fa-solid fa-reply"></i> Balasan Admin
                                            </div>
                                            <p class="text-sm text-slate-800 font-medium mt-1">{{ $tiket->balasan_admin }}</p>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-10 text-slate-400">
                                    <i class="fa-solid fa-inbox text-4xl mb-3"></i>
                                    <p class="font-medium text-sm">Belum ada riwayat tiket konsultasi.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @if($wajibSurvei)
    <!-- Tombol Floating Buat Buka Kuesioner (Target Terbang Modal) -->
    <button id="btnTriggerKuesioner" onclick="bukaKuesioner()" class="fixed bottom-8 right-8 z-40 bg-emerald-600 text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center text-xl hover:bg-emerald-700 hover:scale-110 transition-all duration-300 ring-4 ring-emerald-600/20 group">
        <i class="fa-solid fa-clipboard-check group-hover:rotate-12 transition-transform"></i>
        <span class="absolute -top-12 right-0 bg-slate-900 text-white text-xs px-3 py-2 rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity font-bold shadow-lg">
            Isi Survei Layanan
            <div class="absolute -bottom-1 right-5 w-2 h-2 bg-slate-900 transform rotate-45"></div>
        </span>
        <span class="absolute -top-2 -right-2 bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full border-2 border-white animate-pulse">1</span>
    </button>

    <!-- Modal Kuesioner -->
    <div id="modalWajibSurvei" class="fixed inset-0 z-[100] hidden flex items-center justify-center">
        <!-- Overlay transparan biar modal bisa keliatan terbang -->
        <div id="bgOverlay" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm opacity-0" onclick="tutupKuesionerKeTombol()"></div>
        
        <div id="modalContentSurvei" class="relative bg-white rounded-2xl text-left shadow-2xl w-full max-w-2xl border border-slate-200 z-10 mx-4 flex flex-col max-h-[90vh] opacity-0 scale-50">
            
            <div class="absolute top-4 right-4 z-20">
                <button type="button" onclick="tutupKuesionerKeTombol()" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/20">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="px-8 pt-8 pb-6 bg-slate-900 rounded-t-2xl border-b border-slate-800 text-center flex-shrink-0 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-400 to-indigo-500"></div>
                <div class="w-16 h-16 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-emerald-500/30">
                    <i class="fa-solid fa-clipboard-check text-2xl text-emerald-400"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-white tracking-tight relative z-10">Survei Evaluasi Layanan</h3>
                <p class="text-sm text-slate-400 font-medium mt-2 relative z-10">Tiket perbaikan Anda telah <b>Selesai</b>. Mohon luangkan waktu untuk mengisi kuesioner ini.</p>
            </div>
            
            <form action="{{ route('customer.survei.submit') }}" method="POST" class="px-8 py-6 space-y-6 overflow-y-auto no-scrollbar">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-900 mb-2">Frekuensi Servis (1 Tahun Terakhir)</label>
                        <select name="frekuensi_servis" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih salah satu...</option>
                            <option value="1">Baru 1 kali</option>
                            <option value="2">2 sampai 3 kali</option>
                            <option value="3">4 sampai 5 kali</option>
                            <option value="4">Lebih dari 5 kali</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-900 mb-2">Rata-rata Biaya Servis</label>
                        <select name="rata_pengeluaran" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih nominal...</option>
                            <option value="1">Di bawah Rp 500.000</option>
                            <option value="2">Rp 500.000 - Rp 1.000.000</option>
                            <option value="3">Rp 1.000.000 - Rp 5.000.000</option>
                            <option value="4">Di atas Rp 5.000.000</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-sm font-bold text-slate-900 mb-3 text-center">Skor Kepuasan Anda Terhadap Teknisi</label>
                    <div class="flex justify-center gap-2 md:gap-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer group">
                            <input type="radio" name="skor_kepuasan" value="{{ $i }}" required class="peer sr-only">
                            <div class="w-10 h-10 md:w-14 md:h-14 flex items-center justify-center rounded-full border-2 border-slate-200 text-slate-400 font-bold peer-checked:bg-indigo-600 peer-checked:border-indigo-600 peer-checked:text-white hover:border-indigo-300 transition-all">
                                {{ $i }}
                            </div>
                        </label>
                        @endfor
                    </div>
                    <div class="flex justify-between text-xs font-bold text-slate-400 mt-2 max-w-sm mx-auto">
                        <span>Kecewa (1)</span>
                        <span>Sangat Puas (5)</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                    <div>
                        <label class="block text-sm font-bold text-slate-900 mb-2">Sumber Informasi Bengkel</label>
                        <select name="sumber_informasi" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected>Mengetahui dari...</option>
                            <option value="Rekomendasi Teman">Rekomendasi Teman / Relasi</option>
                            <option value="Pencarian Google">Pencarian Google</option>
                            <option value="Sosial Media">Sosial Media</option>
                            <option value="Lewat Papan Nama">Papan Nama Depan Bengkel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-900 mb-2">Layanan yang Sering Digunakan</label>
                        <select name="jenis_layanan_favorit" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih jenis layanan...</option>
                            <option value="Servis Ringan">Servis Ringan (Perawatan Rutin)</option>
                            <option value="Servis Sedang">Servis Sedang (Ganti Part)</option>
                            <option value="Servis Berat">Servis Berat (Penggantian As Mesin)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-emerald-600 text-white hover:bg-emerald-700 rounded-lg font-bold text-sm tracking-wide transition-all shadow-md mt-6">
                    Kirim Kuesioner <i class="fa-solid fa-paper-plane ml-1"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Script Logika Terbang GSAP -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Kalau dia belum isi kuesioner, jalanin jeda 2 detik terus munculin modalnya
            setTimeout(() => {
                bukaKuesioner();
            }, 2000);
        });

        function bukaKuesioner() {
            const modal = document.getElementById('modalWajibSurvei');
            const overlay = document.getElementById('bgOverlay');
            const content = document.getElementById('modalContentSurvei');
            
            modal.classList.remove('hidden');
            
            // Set posisi default biar gak error kalo dibuka ulang
            gsap.set(content, { x: 0, y: 0, scale: 0.5, opacity: 0 });
            
            // Animasi masuk
            gsap.to(overlay, { opacity: 1, duration: 0.3 });
            gsap.to(content, { scale: 1, opacity: 1, duration: 0.6, ease: "back.out(1.2)" });
        }

        function tutupKuesionerKeTombol() {
            const modal = document.getElementById('modalWajibSurvei');
            const overlay = document.getElementById('bgOverlay');
            const content = document.getElementById('modalContentSurvei');
            const fab = document.getElementById('btnTriggerKuesioner');

            // Hitung posisi kordinat elemen Tombol FAB dan Modal biar terbangnya akurat
            const fabRect = fab.getBoundingClientRect();
            const contentRect = content.getBoundingClientRect();

            const targetX = fabRect.left + (fabRect.width / 2) - (contentRect.left + (contentRect.width / 2));
            const targetY = fabRect.top + (fabRect.height / 2) - (contentRect.top + (contentRect.height / 2));

            // Animasi overlay memudar
            gsap.to(overlay, { opacity: 0, duration: 0.4 });
            
            // Animasi terbang, menyusut, dan menghilang masuk ke tombol FAB
            gsap.to(content, { 
                x: targetX, 
                y: targetY, 
                scale: 0.05, 
                opacity: 0, 
                duration: 0.7, 
                ease: "power3.inOut",
                onComplete: () => {
                    modal.classList.add('hidden');
                    // Reset posisi content biar normal kalau tombolnya diklik lagi
                    gsap.set(content, { x: 0, y: 0, scale: 1 });
                    
                    // Bikin tombol FAB goyang-goyang membal dikit
                    gsap.fromTo(fab, { scale: 0.8 }, { scale: 1, duration: 0.5, ease: "elastic.out(1, 0.3)" });
                }
            });
        }
    </script>
    @endif

</body>
</html>