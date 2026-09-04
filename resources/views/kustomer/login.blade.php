<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kustomer | Bengkel Mas Das Balai Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .bg-corporate-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            background-size: 60px 60px;
            background-image: 
                linear-gradient(to right, rgba(15, 23, 42, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.03) 1px, transparent 1px);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative py-12 px-4 sm:px-6 lg:px-8">
    
    <div class="bg-corporate-grid"></div>

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-10 relative">
        <div class="px-8 pt-8 pb-6 bg-slate-900 text-center">
            <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-700">
                <i class="fa-solid fa-right-to-bracket text-2xl text-indigo-400"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-white tracking-tight">Selamat Datang Kembali</h2>
            <p class="text-slate-400 text-sm mt-2 font-medium">Silakan masuk menggunakan Nomor WhatsApp Anda.</p>
        </div>

        <div class="p-8">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6 text-sm font-medium flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm font-medium flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login-pelanggan') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-2">Nomor WhatsApp</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-brands fa-whatsapp text-slate-400 text-lg"></i>
                        </div>
                        <input type="tel" name="no_wa" value="{{ old('no_wa') }}" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 outline-none transition-all" placeholder="Contoh: 081234567890">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-2">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-slate-400"></i>
                        </div>
                        <input type="password" name="password" required class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 outline-none transition-all" placeholder="Masukkan kata sandi">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-indigo-600 text-white hover:bg-indigo-700 rounded-lg font-bold text-sm tracking-wide transition-all shadow-md">
                    Masuk ke Portal <i class="fa-solid fa-arrow-right-to-bracket ml-2"></i>
                </button>
            </form>

            <div class="mt-8 text-center text-sm font-medium text-slate-500 border-t border-slate-100 pt-6">
                Belum memiliki akun? 
                <a href="{{ url('/register-pelanggan') }}" class="text-indigo-600 hover:text-indigo-800 font-bold transition-colors">Daftar sekarang</a>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-house mr-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>