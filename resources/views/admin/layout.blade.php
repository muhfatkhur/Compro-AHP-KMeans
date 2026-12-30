<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1C1917">
    <title>@yield('title', 'Admin Panel') — Bengkel Mas Das Balai Karya</title>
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
                        'graphite-soft': 'var(--t-graphite-soft)',
                        'graphite-deep': 'var(--t-graphite-deep)',
                        'graphite-line': 'var(--t-graphite-line)',
                        ink: 'var(--t-ink)',
                        muted: 'var(--t-muted)',
                        brand: 'var(--t-brand)',
                        'brand-hover': 'var(--t-brand-hover)',
                        'brand-ink': 'var(--t-brand-ink)',
                        'brand-tint': 'var(--t-brand-tint)'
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
        html, body {
            font-family: var(--font-geist-sans);
            background-color: var(--t-paper);
            color: var(--t-ink);
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, .font-display {
            font-family: var(--font-outfit);
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #D6D3D1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #A8A29E;
        }
        .admin-modal {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            overscroll-behavior: contain;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }
        .admin-modal.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        .admin-modal-panel {
            overscroll-behavior: contain;
            transform: translate3d(0, 12px, 0) scale(0.975);
            opacity: 0;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.18s ease;
        }
        .admin-modal.is-open .admin-modal-panel {
            transform: translate3d(0, 0, 0) scale(1);
            opacity: 1;
        }
        #adminSidebarBackdrop {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.22s ease;
        }
        #adminSidebarBackdrop.is-open {
            opacity: 1;
            pointer-events: auto;
        }
        @keyframes adminContentIn {
            from { opacity: 0; transform: translate3d(0, 6px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        #admin-main > div {
            animation: adminContentIn 0.26s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .admin-alert {
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .admin-alert.is-dismissing {
            opacity: 0;
            transform: translate3d(0, -6px, 0);
            pointer-events: none;
        }
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 2px solid #C2410C;
            outline-offset: 2px;
        }
        input[type="file"]::file-selector-button {
            background-color: #F4F4F2;
            border: 1px solid #E2E0DC;
            color: #1C1917;
            padding: 6px 12px;
            border-radius: 8px;
            margin-right: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        input[type="file"]::file-selector-button:hover {
            background-color: #FFF4E8;
            border-color: #FE7F0C;
        }
        select {
            background-color: #FFFFFF;
            color: #1C1917;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            #admin-main > div {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden flex bg-paper text-graphite selection:bg-brand selection:text-ink">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-brand focus:text-ink focus:font-semibold">
        Lewati ke konten utama
    </a>

    @include('admin.sidebar')

    <div class="flex-1 flex flex-col min-w-0 lg:h-screen lg:overflow-hidden">
        <header class="sticky top-0 z-20 bg-[#FAFAF9]/95 backdrop-blur-sm border-b border-line px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-3 flex-shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        id="adminMenuBtn"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        aria-controls="adminSidebar"
                        onclick="toggleAdminSidebar()"
                        class="lg:hidden w-10 h-10 rounded-lg border border-line bg-white text-graphite flex items-center justify-center hover:border-graphite transition-colors shrink-0">
                    <i class="fa-solid fa-bars text-sm" aria-hidden="true"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="font-display font-bold text-lg sm:text-xl text-ink leading-tight truncate">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="hidden sm:block text-xs text-muted truncate">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-2.5 flex-shrink-0">
                @yield('header_actions')
            </div>
        </header>

        <main id="admin-main" class="flex-1 lg:overflow-y-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-7 pb-20 min-w-0">
            @if(session('success'))
                <div id="adminSuccessAlert"
                     role="status"
                     aria-live="polite"
                     data-auto-dismiss="true"
                     class="admin-alert mb-5 flex items-center justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 pl-4 pr-2.5 py-2.5 text-sm font-medium text-emerald-800">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <i class="fa-solid fa-circle-check text-emerald-700 shrink-0" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button"
                            onclick="dismissAdminAlert('adminSuccessAlert')"
                            aria-label="Tutup notifikasi"
                            class="w-8 h-8 rounded-md text-emerald-700 hover:bg-emerald-100 flex items-center justify-center shrink-0 transition-colors">
                        <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div id="adminErrorAlert"
                     role="alert"
                     aria-live="polite"
                     class="admin-alert mb-5 flex items-start justify-between gap-3 rounded-lg border border-red-200 bg-red-50 pl-4 pr-2.5 py-3 text-sm text-red-800">
                    <div class="min-w-0">
                        <p class="font-semibold mb-1">Periksa kembali data yang diisi:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button"
                            onclick="dismissAdminAlert('adminErrorAlert')"
                            aria-label="Tutup pesan kesalahan"
                            class="w-8 h-8 rounded-md text-red-700 hover:bg-red-100 flex items-center justify-center shrink-0 transition-colors">
                        <i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('modals')

    @include('partials.theme-switcher')

    <script>
        const modalTriggers = new Map();
        let backdropPointerDownTarget = null;
        const focusableSelector = 'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), [tabindex]:not([tabindex="-1"])';

        function syncBodyScrollLock() {
            const hasOpenModal = document.querySelector('.admin-modal.is-open') !== null;
            const sidebar = document.getElementById('adminSidebar');
            const hasOpenMobileDrawer = sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024;
            document.body.classList.toggle('overflow-hidden', hasOpenModal || hasOpenMobileDrawer);
        }

        function toggleAdminSidebar(forceState) {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const btn = document.getElementById('adminMenuBtn');
            if (!sidebar || !backdrop) return;
            const isCurrentlyClosed = sidebar.classList.contains('-translate-x-full');
            const shouldOpen = typeof forceState === 'boolean' ? forceState : isCurrentlyClosed;
            sidebar.classList.toggle('-translate-x-full', !shouldOpen);
            backdrop.classList.toggle('is-open', shouldOpen);
            backdrop.setAttribute('aria-hidden', String(!shouldOpen));
            if (btn) btn.setAttribute('aria-expanded', String(shouldOpen));
            syncBodyScrollLock();
            if (shouldOpen && window.innerWidth < 1024) {
                const closeBtn = sidebar.querySelector('button[aria-label="Tutup menu navigasi"]');
                if (closeBtn) setTimeout(() => closeBtn.focus(), 60);
            } else if (!shouldOpen && window.innerWidth < 1024 && btn && document.activeElement && sidebar.contains(document.activeElement)) {
                btn.focus();
            }
        }

        function openAdminModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            if (document.activeElement instanceof HTMLElement && !modal.contains(document.activeElement)) {
                modalTriggers.set(id, document.activeElement);
            }
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            syncBodyScrollLock();
            const firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea, button[type="submit"], button');
            if (firstInput && window.matchMedia('(min-width: 768px)').matches) {
                setTimeout(() => firstInput.focus(), 70);
            }
        }

        function closeAdminModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            syncBodyScrollLock();
            const trigger = modalTriggers.get(id);
            modalTriggers.delete(id);
            if (trigger && document.body.contains(trigger)) {
                setTimeout(() => trigger.focus(), 40);
            }
        }

        function dismissAdminAlert(id) {
            const el = document.getElementById(id);
            if (!el || el.classList.contains('is-dismissing')) return;
            el.classList.add('is-dismissing');
            setTimeout(() => el.remove(), 220);
        }

        function filterAdminTable(inputId, tbodyId) {
            const input = document.getElementById(inputId);
            const tbody = document.getElementById(tbodyId);
            if (!input || !tbody) return;
            const q = input.value.trim().toLowerCase();
            const rows = tbody.querySelectorAll('tr[data-search-row]');
            let visible = 0;
            rows.forEach((row) => {
                const match = q === '' || row.textContent.toLowerCase().includes(q);
                row.classList.toggle('hidden', !match);
                if (match) visible++;
            });
            const emptyRow = tbody.querySelector('tr[data-search-empty]');
            if (emptyRow) emptyRow.classList.toggle('hidden', visible > 0 || rows.length === 0);
        }

        function formatRupiahInput(elem, hiddenId) {
            const digits = elem.value.replace(/\D/g, '');
            const hidden = document.getElementById(hiddenId);
            if (hidden) hidden.value = digits;
            elem.value = digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
        }

        document.addEventListener('pointerdown', (e) => {
            backdropPointerDownTarget = e.target;
        });

        document.addEventListener('click', (e) => {
            if (
                e.target.classList &&
                e.target.classList.contains('admin-modal') &&
                backdropPointerDownTarget === e.target
            ) {
                closeAdminModal(e.target.id);
            }
            backdropPointerDownTarget = null;
        });

        document.addEventListener('keydown', (e) => {
            const openModals = document.querySelectorAll('.admin-modal.is-open');
            const activeModal = openModals.length > 0 ? openModals[openModals.length - 1] : null;

            if (e.key === 'Escape') {
                if (activeModal) {
                    closeAdminModal(activeModal.id);
                    return;
                }
                const sidebar = document.getElementById('adminSidebar');
                if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                    toggleAdminSidebar(false);
                }
                return;
            }

            if (e.key === 'Tab' && activeModal) {
                const panel = activeModal.querySelector('.admin-modal-panel') || activeModal;
                const focusables = Array.from(panel.querySelectorAll(focusableSelector))
                    .filter((el) => el.offsetParent !== null);
                if (focusables.length === 0) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && (document.activeElement === first || !panel.contains(document.activeElement))) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && (document.activeElement === last || !panel.contains(document.activeElement))) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                const backdrop = document.getElementById('adminSidebarBackdrop');
                const btn = document.getElementById('adminMenuBtn');
                if (backdrop) {
                    backdrop.classList.remove('is-open');
                    backdrop.setAttribute('aria-hidden', 'true');
                }
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
            syncBodyScrollLock();
        }, { passive: true });

        document.addEventListener('DOMContentLoaded', () => {
            const successAlert = document.querySelector('.admin-alert[data-auto-dismiss="true"]');
            if (successAlert) {
                let timer = null;
                const start = () => {
                    clearTimeout(timer);
                    timer = setTimeout(() => dismissAdminAlert(successAlert.id), 5500);
                };
                const stop = () => clearTimeout(timer);
                successAlert.addEventListener('mouseenter', stop);
                successAlert.addEventListener('mouseleave', start);
                successAlert.addEventListener('focusin', stop);
                successAlert.addEventListener('focusout', start);
                start();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

