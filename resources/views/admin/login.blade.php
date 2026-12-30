<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1C1917">
    <title>Masuk Admin — Bengkel Mas Das Balai Karya</title>
    @include('partials.fonts')
    @include('partials.theme-init')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        paper: 'var(--t-paper)',
                        surface: 'var(--t-surface)',
                        line: 'var(--t-line)',
                        graphite: 'var(--t-graphite)',
                        ink: 'var(--t-ink)',
                        muted: 'var(--t-muted)',
                        brand: 'var(--t-brand)',
                        'brand-hover': 'var(--t-brand-hover)',
                        'brand-ink': 'var(--t-brand-ink)'
                    },
                    fontFamily: {
                        display: ['var(--font-outfit)'],
                        sans: ['var(--font-geist-sans)'],
                        mono: ['var(--font-geist-mono)']
                    }
                }
            }
        };
    </script>
    <style>
        body {
            font-family: var(--font-geist-sans);
            background-color: var(--t-paper);
            color: var(--t-ink);
            -webkit-font-smoothing: antialiased;
        }
        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 2px solid #C2410C;
            outline-offset: 2px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 selection:bg-brand selection:text-ink">
    <main class="w-full max-w-[420px]">
        <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
            <div class="h-1.5 bg-brand"></div>
            <div class="p-6 sm:p-8">
                <div class="mb-7">
                    <div class="keep-light inline-flex items-center bg-[#FAFAF9] border border-line rounded-lg px-3 py-2 mb-5">
                        <img src="{{ asset('images/logo-hd.png') }}" alt="Logo Bengkel Mas Das Balai Karya" width="165" height="42" class="h-9 w-auto object-contain">
                    </div>
                    <h1 class="font-display font-bold text-2xl text-ink tracking-tight">Masuk Panel Admin</h1>
                    <p class="text-sm text-muted mt-1">Kelola produk, layanan, pelanggan, dan pesan masuk bengkel.</p>
                </div>

                @if(session('error'))
                    <div role="alert" aria-live="polite" class="mb-5 flex items-center gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm font-medium text-red-800">
                        <i class="fa-solid fa-circle-exclamation shrink-0" aria-hidden="true"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.authenticate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="login-email" class="block text-sm font-medium text-ink mb-1.5">Email</label>
                        <input id="login-email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               autocomplete="username"
                               spellcheck="false"
                               placeholder="nama@domain.com…"
                               required
                               class="w-full h-11 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                    </div>
                    <div>
                        <label for="login-password" class="block text-sm font-medium text-ink mb-1.5">Password</label>
                        <input id="login-password"
                               type="password"
                               name="password"
                               autocomplete="current-password"
                               placeholder="Masukkan password…"
                               required
                               class="w-full h-11 px-3.5 rounded-lg bg-[#FAFAF9] border border-line text-base sm:text-sm text-ink placeholder:text-[#A8A29E] focus:border-brand-ink transition-colors">
                    </div>
                    <button type="submit"
                            class="w-full h-11 mt-2 rounded-lg bg-brand hover:bg-brand-hover text-ink text-sm font-bold transition-colors flex items-center justify-center gap-2">
                        <span>Masuk Dashboard</span>
                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-line flex items-center justify-between text-xs text-muted">
                    <span>Bengkel Mas Das Balai Karya</span>
                    <a href="{{ route('beranda') }}" class="font-medium text-brand-ink hover:underline">Kembali ke beranda</a>
                </div>
            </div>
        </div>
    </main>
    @include('partials.theme-switcher')
</body>
</html>
