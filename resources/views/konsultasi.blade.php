<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Konsultasi | Bengkel Mas Das</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #09090b;
            color: #d4d4d8;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        .ambient-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(234, 88, 12, 0.08) 0%, rgba(9, 9, 11, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            filter: blur(60px);
        }
        .glass-nav {
            background: rgba(9, 9, 11, 0.7);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .btn-primary {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 20px rgba(234, 88, 12, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 30px rgba(234, 88, 12, 0.4);
            transform: scale(1.02);
        }
        .form-input {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #ea580c;
            background: rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
            outline: none;
        }
        .ultra-card {
            background: #09090b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5);
        }
        .hero-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 1;
            mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="selection:bg-orange-500/30 selection:text-orange-200 min-h-screen flex flex-col relative">

    <nav class="fixed top-0 w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('beranda') }}" class="flex items-center gap-4 cursor-pointer group">
                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-white/10 shadow-[inset_0_1px_1px_rgba(255,255,255,0.1)] group-hover:border-orange-500/50 transition-colors">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Logo Mas Das" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="font-extrabold text-xl tracking-tight text-white leading-none">Mas Das</h1>
                        <p class="text-[10px] font-bold text-orange-500 uppercase tracking-widest mt-1">Balai Karya</p>
                    </div>
                </a>
                
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="{{ route('beranda') }}" class="text-sm font-semibold text-zinc-400 hover:text-white transition-colors relative group">
                        Beranda
                        <span class="absolute -bottom-2 left-0 w-full h-[2px] bg-orange-500 rounded-full scale-0 group-hover:scale-100 transition-transform origin-left"></span>
                    </a>
                    <a href="{{ route('customer.konsultasi') }}" class="text-sm font-medium text-white transition-colors relative group">
                        Ruang Konsultasi
                        <span class="absolute -bottom-2 left-0 w-full h-[2px] bg-orange-500 rounded-full"></span>
                    </a>
                </div>

                <div class="flex items-center gap-4 relative">
                    <div class="relative">
                        <button onclick="toggleDropdown()" id="btnDropdown" class="flex items-center gap-3 bg-white/[0.02] border border-white/5 px-5 py-2.5 rounded-xl text-sm font-bold text-white hover:bg-white/[0.05] hover:border-white/10 transition-all select-none">
                            <div class="w-6 h-6 bg-orange-500/10 border border-orange-500/20 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-user text-orange-500 text-xs"></i>
                            </div>
                            <span>{{ Auth::guard('pelanggan')->user()->nama_lengkap }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-zinc-500 transition-transform duration-300" id="dropdownArrow"></i>
                        </button>
                        
                        <div id="userDropdown" class="absolute right-0 mt-2 w-52 bg-[#09090b] border border-white/10 rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.7)] p-2 hidden z-50 transform scale-95 opacity-0 transition-all duration-200 origin-top-right backdrop-blur-md">
                            <div class="px-3 py-2 border-b border-white/[0.05] mb-1">
                                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">ID Kustomer</p>
                                <p class="text-xs text-zinc-300 font-mono mt-0.5 truncate">{{ Auth::guard('pelanggan')->user()->no_wa }}</p>
                            </div>
                            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-zinc-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors">
                                <i class="fa-solid fa-gauge-high text-orange-500 w-4"></i> Dashboard
                            </a>
                            <form action="{{ route('customer.logout') }}" method="POST" class="block w-full mt-1">
                                @csrf
                                <button type="submit" class="flex items-center gap-2.5 w-full text-left px-3 py-2 text-xs font-bold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-lg transition-colors">
                                    <i class="fa-solid fa-right-from-bracket w-4"></i> Keluar Sesi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full pt-32 pb-20 relative z-10">
        <div class="hero-pattern"></div>
        <div class="ambient-glow right-[-10%] top-[20%]"></div>
        <div class="ambient-glow left-[-10%] bottom-[10%]"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            
            <div class="text-center mb-12 gs-reveal">
                <span class="text-orange-500 font-bold uppercase tracking-widest text-xs mb-3 block"><i class="fa-solid fa-headset mr-2"></i> Ruang Konsultasi Aktif</span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tighter mb-4">Pusat Bantuan <span class="text-zinc-500">Teknis.</span></h1>
                <p class="text-zinc-400 text-sm md:text-base max-w-2xl mx-auto leading-relaxed">Jelaskan kerusakan mesin yang dialami atau pantau riwayat konsultasi Anda sebelumnya.</p>
            </div>

            @if (session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-5 py-4 rounded-xl mb-8 text-sm font-bold flex items-center gap-3 shadow-lg gs-reveal max-w-4xl mx-auto">
                    <i class="fa-solid fa-circle-check text-lg mt-0.5"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            
            @if ($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-5 py-4 rounded-xl mb-8 text-sm font-bold flex items-start gap-3 shadow-lg gs-reveal max-w-4xl mx-auto">
                    <i class="fa-solid fa-triangle-exclamation text-lg mt-0.5"></i>
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-5 gs-reveal">
                    <div class="ultra-card p-8 rounded-2xl sticky top-28 shadow-2xl shadow-black/50">
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-white/5">
                            <div class="w-12 h-12 bg-orange-500/10 rounded-xl flex items-center justify-center text-orange-500">
                                <i class="fa-solid fa-clipboard-question text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-white text-lg tracking-tight">Buat Pesan Baru</h3>
                                <p class="text-xs text-zinc-400 font-medium mt-0.5">Formulir Konsultasi.</p>
                            </div>
                        </div>

                        <!-- ENCTYPE MULTIPART FORM DATA WAJIB ADA DI SINI BANGSAT -->
                        <form action="{{ route('customer.konsultasi.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Pokok Permasalahan <span class="text-orange-500">*</span></label>
                                <input type="text" name="judul_kendala" value="{{ old('judul_kendala') }}" required class="form-input w-full px-4 py-3.5 rounded-xl text-sm font-medium focus:ring-2 focus:ring-orange-500/50" placeholder="Misal: Mesin mati total">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Rincian Kronologi <span class="text-orange-500">*</span></label>
                                <textarea name="pesan_pelanggan" rows="5" required class="form-input w-full px-4 py-3.5 rounded-xl text-sm font-medium resize-none focus:ring-2 focus:ring-orange-500/50 leading-relaxed" placeholder="Jelaskan detail suara, bau, atau kondisi aneh pada mesin..."></textarea>
                            </div>

                            <!-- INPUT GAMBAR BARU -->
                            <div>
                                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Lampiran Foto (Opsional)</label>
                                <input type="file" name="gambar_kendala" accept="image/jpeg, image/png, image/jpg" class="form-input w-full px-4 py-3 rounded-xl text-sm font-medium focus:ring-2 focus:ring-orange-500/50 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-orange-500/10 file:text-orange-500 hover:file:bg-orange-500/20 transition-all cursor-pointer">
                                <p class="text-[10px] text-zinc-500 mt-2 font-medium"><i class="fa-solid fa-circle-info mr-1"></i> Format JPG/PNG, maksimal 5MB. Membantu mekanik menganalisa lebih cepat.</p>
                            </div>

                            <button type="submit" class="w-full py-4 btn-primary rounded-xl font-bold text-sm tracking-wide transition-all flex justify-center items-center gap-2 mt-2">
                                Kirim Konsultasi <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-7 gs-reveal space-y-6">
                    <div class="px-2 flex items-center justify-between">
                        <h3 class="text-lg font-extrabold text-white tracking-tight">Riwayat konsultasi & Balasan</h3>
                        <span class="bg-white/5 border border-white/10 px-3 py-1 rounded-full text-xs font-bold text-zinc-400">Total: {{ count($dataKonsultasi ?? []) }} konsultasi</span>
                    </div>

                    @forelse($dataKonsultasi ?? [] as $tiket)
                        <div class="ultra-card p-6 md:p-8 rounded-2xl hover:border-orange-500/30 transition-colors group">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 pb-5 border-b border-white/5">
                                <div>
                                    <span class="text-xs font-bold text-zinc-500 font-mono tracking-widest">{{ $tiket->kode_tiket }}</span>
                                    <h4 class="font-extrabold text-white text-lg mt-1 tracking-tight group-hover:text-orange-400 transition-colors">{{ $tiket->judul_kendala }}</h4>
                                </div>
                                <div>
                                    @if($tiket->status == 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-yellow-500/10 text-yellow-500 border border-yellow-500/20 rounded-md text-xs font-bold uppercase tracking-widest">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span> Menunggu
                                        </span>
                                    @elseif($tiket->status == 'dibalas')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded-md text-xs font-bold uppercase tracking-widest">
                                            <i class="fa-solid fa-reply"></i> Dibalas Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-md text-xs font-bold uppercase tracking-widest">
                                            <i class="fa-solid fa-check-double"></i> Selesai
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mb-5">
                                <p class="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2">Pesan Anda</p>
                                <p class="text-sm text-zinc-300 leading-relaxed font-medium">{{ $tiket->pesan_pelanggan }}</p>
                                
                                <!-- TAMPILAN GAMBAR KALO KUSTOMER UPLOAD -->
                                @if($tiket->gambar_kendala)
                                <div class="mt-4">
                                    <a href="{{ asset('storage/' . $tiket->gambar_kendala) }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-orange-400 hover:text-orange-300 transition-colors bg-orange-500/10 px-3 py-1.5 rounded-lg border border-orange-500/20 w-fit">
                                        <i class="fa-solid fa-image"></i> Lihat Lampiran Foto Anda
                                    </a>
                                </div>
                                @endif
                            </div>
                            
                            @if($tiket->balasan_admin)
                                <div class="bg-[#050505] p-5 rounded-xl border border-white/5 border-l-2 border-l-orange-500 relative mt-4">
                                    <p class="text-[10px] font-bold text-orange-500 uppercase tracking-widest mb-2 flex items-center gap-2">
                                        <i class="fa-solid fa-user-gear"></i> Jawaban Kepala Mekanik
                                    </p>
                                    <p class="text-sm text-zinc-300 leading-relaxed">{{ $tiket->balasan_admin }}</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="ultra-card rounded-2xl py-20 text-center text-zinc-500 border-dashed border-white/10 border-2">
                            <i class="fa-solid fa-inbox text-4xl mb-4 text-zinc-700"></i>
                            <p class="font-bold text-sm tracking-wide">Belum ada riwayat tiket konsultasi.</p>
                            <p class="text-xs mt-1">Tiket yang Anda buat akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>

    @if($wajibSurvei ?? false)
    <button id="btnTriggerKuesioner" onclick="bukaKuesioner()" class="fixed bottom-8 right-8 z-40 bg-orange-600 text-white w-14 h-14 rounded-full shadow-[0_0_20px_rgba(234,88,12,0.4)] flex items-center justify-center text-xl hover:bg-orange-500 hover:scale-110 transition-all duration-300 ring-4 ring-orange-500/20 group">
        <i class="fa-solid fa-clipboard-check group-hover:rotate-12 transition-transform"></i>
        <span class="absolute -top-12 right-0 bg-white text-[#09090b] text-xs px-3 py-2 rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity font-bold shadow-lg">
            Isi Survei Layanan
            <div class="absolute -bottom-1 right-5 w-2 h-2 bg-white transform rotate-45"></div>
        </span>
        <span class="absolute -top-2 -right-2 bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full border-2 border-[#09090b] animate-pulse">1</span>
    </button>

    <div id="modalWajibSurvei" class="fixed inset-0 z-[100] hidden flex items-center justify-center">
        <div id="bgOverlay" class="absolute inset-0 bg-[#000000]/80 backdrop-blur-sm opacity-0" onclick="tutupKuesionerKeTombol()"></div>
        
        <div id="modalContentSurvei" class="relative bg-[#09090b] rounded-2xl text-left shadow-[0_0_50px_rgba(0,0,0,0.8)] w-full max-w-2xl border border-white/10 z-10 mx-4 flex flex-col max-h-[90vh] opacity-0 scale-50">
            
            <div class="absolute top-4 right-4 z-20">
                <button type="button" onclick="tutupKuesionerKeTombol()" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/5 hover:bg-white/10 text-zinc-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="px-8 pt-8 pb-6 bg-[#050505] rounded-t-2xl border-b border-white/5 text-center flex-shrink-0 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-500 to-rose-500"></div>
                <div class="w-16 h-16 bg-orange-500/10 rounded-full flex items-center justify-center mx-auto mb-4 border border-orange-500/20 shadow-[inset_0_0_20px_rgba(234,88,12,0.1)]">
                    <i class="fa-solid fa-clipboard-check text-2xl text-orange-500"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-white tracking-tight relative z-10">Survei Evaluasi Layanan</h3>
                <p class="text-sm text-zinc-400 font-medium mt-2 relative z-10">Tiket perbaikan Anda telah <b>Selesai</b>. Mohon luangkan waktu untuk mengisi kuesioner ini.</p>
            </div>
            
            <form action="{{ route('customer.survei.submit') }}" method="POST" class="px-8 py-6 space-y-6 overflow-y-auto no-scrollbar">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Frekuensi Servis (1 Tahun)</label>
                        <select name="frekuensi_servis" required class="form-input w-full px-4 py-3.5 rounded-xl text-sm font-medium appearance-none cursor-pointer">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih salah satu...</option>
                            <option value="1" class="bg-zinc-900 text-white">Baru 1 kali</option>
                            <option value="2" class="bg-zinc-900 text-white">2 sampai 3 kali</option>
                            <option value="3" class="bg-zinc-900 text-white">4 sampai 5 kali</option>
                            <option value="4" class="bg-zinc-900 text-white">Lebih dari 5 kali</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Rata-rata Biaya Servis</label>
                        <select name="rata_pengeluaran" required class="form-input w-full px-4 py-3.5 rounded-xl text-sm font-medium appearance-none cursor-pointer">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih nominal...</option>
                            <option value="1" class="bg-zinc-900 text-white">Di bawah Rp 500.000</option>
                            <option value="2" class="bg-zinc-900 text-white">Rp 500.000 - Rp 1.000.000</option>
                            <option value="3" class="bg-zinc-900 text-white">Rp 1.000.000 - Rp 5.000.000</option>
                            <option value="4" class="bg-zinc-900 text-white">Di atas Rp 5.000.000</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/5">
                    <label class="block text-sm font-bold text-white mb-4 text-center tracking-wide">Skor Kepuasan Anda Terhadap Teknisi</label>
                    <div class="flex justify-center gap-2 md:gap-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer group">
                            <input type="radio" name="skor_kepuasan" value="{{ $i }}" required class="peer sr-only">
                            <div class="w-10 h-10 md:w-14 md:h-14 flex items-center justify-center rounded-full border border-white/10 bg-white/5 text-zinc-400 font-bold peer-checked:bg-orange-500 peer-checked:border-orange-500 peer-checked:text-white hover:border-orange-500/50 hover:bg-orange-500/10 transition-all">
                                {{ $i }}
                            </div>
                        </label>
                        @endfor
                    </div>
                    <div class="flex justify-between text-xs font-bold text-zinc-500 mt-3 max-w-sm mx-auto uppercase tracking-widest">
                        <span>Kecewa (1)</span>
                        <span>Sangat Puas (5)</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-white/5">
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Sumber Informasi</label>
                        <select name="sumber_informasi" required class="form-input w-full px-4 py-3.5 rounded-xl text-sm font-medium appearance-none cursor-pointer">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Mengetahui dari...</option>
                            <option value="Rekomendasi Teman" class="bg-zinc-900 text-white">Rekomendasi Teman / Relasi</option>
                            <option value="Pencarian Google" class="bg-zinc-900 text-white">Pencarian Google</option>
                            <option value="Sosial Media" class="bg-zinc-900 text-white">Sosial Media</option>
                            <option value="Lewat Papan Nama" class="bg-zinc-900 text-white">Papan Nama Depan Bengkel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Layanan Favorit</label>
                        <select name="jenis_layanan_favorit" required class="form-input w-full px-4 py-3.5 rounded-xl text-sm font-medium appearance-none cursor-pointer">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih jenis layanan...</option>
                            <option value="Servis Ringan" class="bg-zinc-900 text-white">Servis Ringan (Perawatan Rutin)</option>
                            <option value="Servis Sedang" class="bg-zinc-900 text-white">Servis Sedang (Ganti Part)</option>
                            <option value="Servis Berat" class="bg-zinc-900 text-white">Servis Berat (Penggantian As Mesin)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 btn-primary rounded-xl font-bold text-sm tracking-wide transition-all shadow-lg mt-6 flex justify-center items-center gap-2">
                    Kirim Kuesioner <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", (event) => {
            gsap.from(".gs-reveal", {
                y: 30,
                opacity: 0,
                duration: 0.8,
                stagger: 0.15,
                ease: "power3.out"
            });

            if(document.getElementById('btnTriggerKuesioner')) {
                setTimeout(() => {
                    bukaKuesioner();
                }, 2000);
            }
        });

        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            const arrow = document.getElementById('dropdownArrow');
            if (dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('hidden');
                setTimeout(() => {
                    dropdown.classList.remove('scale-95', 'opacity-0');
                    dropdown.classList.add('scale-100', 'opacity-100');
                    arrow.classList.add('rotate-180');
                }, 10);
            } else {
                dropdown.classList.remove('scale-100', 'opacity-100');
                dropdown.classList.add('scale-95', 'opacity-0');
                arrow.classList.remove('rotate-180');
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                }, 200);
            }
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            const button = document.getElementById('btnDropdown');
            if (dropdown && !dropdown.contains(e.target) && button && !button.contains(e.target)) {
                dropdown.classList.remove('scale-100', 'opacity-100');
                dropdown.classList.add('scale-95', 'opacity-0');
                if(document.getElementById('dropdownArrow')) {
                    document.getElementById('dropdownArrow').classList.remove('rotate-180');
                }
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                }, 200);
            }
        });

        function bukaKuesioner() {
            const modal = document.getElementById('modalWajibSurvei');
            const overlay = document.getElementById('bgOverlay');
            const content = document.getElementById('modalContentSurvei');
            
            modal.classList.remove('hidden');
            gsap.set(content, { x: 0, y: 0, scale: 0.5, opacity: 0 });
            gsap.to(overlay, { opacity: 1, duration: 0.3 });
            gsap.to(content, { scale: 1, opacity: 1, duration: 0.6, ease: "back.out(1.2)" });
        }

        function tutupKuesionerKeTombol() {
            const modal = document.getElementById('modalWajibSurvei');
            const overlay = document.getElementById('bgOverlay');
            const content = document.getElementById('modalContentSurvei');
            const fab = document.getElementById('btnTriggerKuesioner');

            const fabRect = fab.getBoundingClientRect();
            const contentRect = content.getBoundingClientRect();

            const targetX = fabRect.left + (fabRect.width / 2) - (contentRect.left + (contentRect.width / 2));
            const targetY = fabRect.top + (fabRect.height / 2) - (contentRect.top + (contentRect.height / 2));

            gsap.to(overlay, { opacity: 0, duration: 0.4 });
            gsap.to(content, { 
                x: targetX, 
                y: targetY, 
                scale: 0.05, 
                opacity: 0, 
                duration: 0.7, 
                ease: "power3.inOut",
                onComplete: () => {
                    modal.classList.add('hidden');
                    gsap.set(content, { x: 0, y: 0, scale: 1 });
                    gsap.fromTo(fab, { scale: 0.8 }, { scale: 1, duration: 0.5, ease: "elastic.out(1, 0.3)" });
                }
            });
        }
    </script>
</body>
</html>