@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Traffic website, klik WhatsApp, dan pesan masuk • ' . (Auth::user()->name ?? 'Admin'))

@section('header_actions')
    <div class="hidden sm:inline-flex items-center p-1 rounded-lg border border-line bg-surface" role="group" aria-label="Rentang waktu statistik">
        <a href="{{ route('admin.dashboard', ['range' => 7]) }}"
           class="px-3 h-8 rounded-md text-xs font-semibold inline-flex items-center transition-colors {{ ($range ?? 30) === 7 ? 'bg-graphite text-[#FAFAF9]' : 'text-muted hover:text-ink' }}">
            7 hari
        </a>
        <a href="{{ route('admin.dashboard', ['range' => 30]) }}"
           class="px-3 h-8 rounded-md text-xs font-semibold inline-flex items-center transition-colors {{ ($range ?? 30) === 30 ? 'bg-graphite text-[#FAFAF9]' : 'text-muted hover:text-ink' }}">
            30 hari
        </a>
    </div>
    <a href="{{ route('admin.produk') }}"
       class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 sm:px-4 rounded-lg bg-brand hover:bg-brand-hover text-ink text-xs font-bold transition-colors">
        <i class="fa-solid fa-plus text-[11px]" aria-hidden="true"></i>
        <span>Kelola Produk</span>
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="sm:hidden inline-flex items-center p-1 rounded-lg border border-line bg-surface" role="group" aria-label="Rentang waktu statistik">
            <a href="{{ route('admin.dashboard', ['range' => 7]) }}"
               class="px-3.5 h-8 rounded-md text-xs font-semibold inline-flex items-center transition-colors {{ ($range ?? 30) === 7 ? 'bg-graphite text-[#FAFAF9]' : 'text-muted hover:text-ink' }}">
                7 hari
            </a>
            <a href="{{ route('admin.dashboard', ['range' => 30]) }}"
               class="px-3.5 h-8 rounded-md text-xs font-semibold inline-flex items-center transition-colors {{ ($range ?? 30) === 30 ? 'bg-graphite text-[#FAFAF9]' : 'text-muted hover:text-ink' }}">
                30 hari
            </a>
        </div>

        @if(!($analyticsReady ?? true))
            <div role="status" class="rounded-lg border border-[#FED7AA] bg-brand-tint px-4 py-3 text-sm text-brand-ink flex items-start gap-2.5">
                <i class="fa-solid fa-circle-info mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>Tabel <code class="font-mono text-xs font-semibold">analytics_events</code> belum dibuat di database ini. Jalankan migrasi agar traffic kunjungan dan klik WhatsApp mulai tercatat otomatis.</span>
            </div>
        @endif

        <section aria-label="Ringkasan statistik" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-surface border border-line rounded-xl p-4 sm:p-5">
                <p class="text-xs font-medium text-muted">Kunjungan ({{ $range ?? 30 }} hr)</p>
                <div class="flex items-baseline justify-between gap-2 mt-2.5">
                    <span class="font-display text-2xl sm:text-3xl font-bold text-ink tabular-nums">{{ number_format($kunjunganTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="font-mono text-[11px] font-medium text-muted tabular-nums">{{ number_format($pengunjungUnik ?? 0, 0, ',', '.') }} unik</span>
                </div>
            </div>
            <div class="bg-surface border border-line rounded-xl p-4 sm:p-5 border-l-4 border-l-brand">
                <p class="text-xs font-medium text-muted">Klik WhatsApp ({{ $range ?? 30 }} hr)</p>
                <div class="flex items-baseline justify-between gap-2 mt-2.5">
                    <span class="font-display text-2xl sm:text-3xl font-bold text-brand-ink tabular-nums">{{ number_format($klikWaTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="font-mono text-[11px] font-medium text-brand-ink bg-brand-tint border border-[#FED7AA] px-2 py-0.5 rounded tabular-nums">{{ $conversionRate ?? 0 }}%</span>
                </div>
            </div>
            <div class="bg-surface border border-line rounded-xl p-4 sm:p-5">
                <p class="text-xs font-medium text-muted">Pesan Form Kontak</p>
                <div class="flex items-baseline justify-between gap-2 mt-2.5">
                    <span class="font-display text-2xl sm:text-3xl font-bold text-ink tabular-nums">{{ number_format($totalPesan ?? 0, 0, ',', '.') }}</span>
                    <a href="{{ route('admin.kontak') }}" class="text-xs font-semibold text-brand-ink hover:underline">Buka</a>
                </div>
            </div>
            <div class="bg-surface border border-line rounded-xl p-4 sm:p-5">
                <p class="text-xs font-medium text-muted">Produk &amp; Layanan</p>
                <div class="flex items-baseline justify-between gap-2 mt-2.5">
                    <span class="font-display text-2xl sm:text-3xl font-bold text-ink tabular-nums">{{ $totalProduk ?? 0 }}</span>
                    <span class="text-xs text-muted tabular-nums">{{ $totalLayanan ?? 0 }} servis</span>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-12 gap-4 sm:gap-5">
            <div class="xl:col-span-8 bg-surface border border-line rounded-xl p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-line">
                    <div>
                        <h2 class="font-display font-bold text-base text-ink">Traffic Kunjungan &amp; Klik WhatsApp</h2>
                        <p class="text-xs text-muted mt-0.5">{{ $range ?? 30 }} hari terakhir (admin login dan bot tidak dihitung)</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium text-muted">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-graphite inline-block"></span>Kunjungan</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-brand inline-block"></span>Klik WA</span>
                    </div>
                </div>
                <div class="h-[250px] sm:h-[280px] relative w-full">
                    <canvas id="chartTraffic" role="img" aria-label="Grafik kunjungan website dan klik tombol WhatsApp selama {{ $range ?? 30 }} hari terakhir"></canvas>
                </div>
            </div>

            <div class="xl:col-span-4 bg-surface border border-line rounded-xl p-5 sm:p-6 flex flex-col justify-between gap-6">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-4 border-b border-line">
                        <h2 class="font-display font-bold text-base text-ink">Paling Sering Diklik WA</h2>
                        <span class="font-mono text-[11px] text-muted">Top 5</span>
                    </div>

                    @php
                        $topList = $topWaLabels ?? collect([]);
                        $maxWa = max(1, (int) ($topList->max('total') ?? 1));
                    @endphp

                    @if($topList->count() > 0)
                        <ul class="space-y-3.5 mt-4">
                            @foreach($topList as $item)
                                @php $pct = max(8, (int) round(($item->total / $maxWa) * 100)); @endphp
                                <li>
                                    <div class="flex items-baseline justify-between gap-3 text-sm mb-1.5">
                                        <span class="font-medium text-ink truncate">{{ $item->label }}</span>
                                        <span class="font-mono text-xs font-semibold text-brand-ink tabular-nums shrink-0">{{ $item->total }}×</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-paper overflow-hidden">
                                        <div class="h-full rounded-full bg-brand" style="width: {{ $pct }}%"></div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="py-8 text-center">
                            <div class="w-10 h-10 rounded-full bg-paper border border-line flex items-center justify-center mx-auto mb-2.5 text-muted">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </div>
                            <p class="text-sm font-medium text-ink">Belum ada klik WA tercatat</p>
                            <p class="text-xs text-muted mt-1">Data muncul otomatis saat pengunjung menekan tombol WhatsApp di web publik.</p>
                        </div>
                    @endif
                </div>

                @if(($topReferrers ?? collect([]))->count() > 0)
                    <div class="pt-4 border-t border-line">
                        <p class="text-xs font-semibold text-muted mb-2.5">Sumber Kunjungan</p>
                        <ul class="space-y-1.5 text-xs">
                            @foreach($topReferrers as $ref)
                                <li class="flex items-center justify-between gap-3">
                                    <span class="text-graphite truncate">{{ $ref->source }}</span>
                                    <span class="font-mono font-semibold text-muted tabular-nums">{{ $ref->total }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-2.5 pt-4 border-t border-line">
                    <a href="{{ route('admin.layanan') }}"
                       class="h-10 rounded-lg border border-line bg-white hover:border-graphite text-ink text-xs font-semibold inline-flex items-center justify-center transition-colors">
                        Master Layanan
                    </a>
                    <a href="{{ route('admin.kontak') }}"
                       class="h-10 rounded-lg bg-brand hover:bg-brand-hover text-ink text-xs font-bold inline-flex items-center justify-center transition-colors">
                        Pesan Masuk
                    </a>
                </div>
            </div>
        </section>

        <section class="bg-surface border border-line rounded-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-display font-bold text-base text-ink">Pesan Terbaru dari Website</h2>
                    <p class="text-xs text-muted mt-0.5">5 pesan terakhir dari formulir halaman Kontak</p>
                </div>
                <a href="{{ route('admin.kontak') }}" class="text-xs font-semibold text-brand-ink hover:underline whitespace-nowrap">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF9] border-b border-line text-xs font-semibold text-muted">
                            <th class="py-3 px-5 sm:px-6 whitespace-nowrap">Pengirim</th>
                            <th class="py-3 px-4 whitespace-nowrap">Topik</th>
                            <th class="py-3 px-4">Pesan</th>
                            <th class="py-3 px-5 sm:px-6 text-right whitespace-nowrap">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-sm">
                        @forelse($pesanTerbaru as $psn)
                            <tr class="hover:bg-[#FAFAF9] transition-colors">
                                <td class="py-3.5 px-5 sm:px-6 font-semibold text-ink whitespace-nowrap">{{ $psn->nama }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center text-xs font-medium px-2 py-0.5 rounded bg-brand-tint border border-[#FED7AA] text-brand-ink">{{ $psn->topik ?? 'Umum' }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-muted truncate max-w-md">{{ $psn->pesan }}</td>
                                <td class="py-3.5 px-5 sm:px-6 text-right font-mono text-xs text-muted whitespace-nowrap tabular-nums">
                                    {{ $psn->created_at ? date('d M Y, H:i', strtotime($psn->created_at)) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-sm text-muted">
                                    Belum ada pesan masuk dari formulir website.
                                    @if(($tiketPending ?? 0) > 0)
                                        <a href="{{ route('admin.konsultasi') }}" class="text-brand-ink font-semibold hover:underline ml-1">Lihat {{ $tiketPending }} tiket lama</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
    <script>
        (function () {
            const canvas = document.getElementById('chartTraffic');
            if (!canvas || typeof Chart === 'undefined') return;
            const ctx = canvas.getContext('2d');
            const waGradient = ctx.createLinearGradient(0, 0, 0, 260);
            waGradient.addColorStop(0, 'rgba(254, 127, 12, 0.24)');
            waGradient.addColorStop(1, 'rgba(254, 127, 12, 0.0)');

            function readThemeVar(name, fallback) {
                return getComputedStyle(document.documentElement).getPropertyValue(name).trim() || fallback;
            }

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels ?? []),
                    datasets: [
                        {
                            label: 'Kunjungan',
                            data: @json($chartViews ?? []),
                            borderColor: readThemeVar('--t-chart-views', '#1C1917'),
                            backgroundColor: 'rgba(28, 25, 23, 0.04)',
                            borderWidth: 2,
                            pointBackgroundColor: readThemeVar('--t-surface', '#FFFFFF'),
                            pointBorderColor: readThemeVar('--t-chart-views', '#1C1917'),
                            pointBorderWidth: 1.75,
                            pointRadius: 2.5,
                            pointHoverRadius: 5,
                            fill: false,
                            tension: 0.25
                        },
                        {
                            label: 'Klik WA',
                            data: @json($chartWa ?? []),
                            borderColor: '#FE7F0C',
                            backgroundColor: waGradient,
                            borderWidth: 2.25,
                            pointBackgroundColor: readThemeVar('--t-surface', '#FFFFFF'),
                            pointBorderColor: readThemeVar('--t-brand-ink', '#C2410C'),
                            pointBorderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5.5,
                            fill: true,
                            tension: 0.25
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#141413',
                            titleColor: '#FAFAF9',
                            bodyColor: '#D6D3D1',
                            padding: 10,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: readThemeVar('--t-chart-grid', '#E2E0DC') },
                            border: { display: false },
                            ticks: {
                                precision: 0,
                                font: { family: "'Geist Mono', monospace", size: 11 },
                                color: readThemeVar('--t-chart-tick', '#57534E')
                            }
                        },
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                maxTicksLimit: 10,
                                font: { family: "'Geist Mono', monospace", size: 11 },
                                color: readThemeVar('--t-chart-tick', '#57534E')
                            }
                        }
                    }
                }
            });

            window.addEventListener('mbk-theme-change', function () {
                const viewsColor = readThemeVar('--t-chart-views', '#1C1917');
                const surfaceColor = readThemeVar('--t-surface', '#FFFFFF');
                const brandInk = readThemeVar('--t-brand-ink', '#C2410C');
                const gridColor = readThemeVar('--t-chart-grid', '#E2E0DC');
                const tickColor = readThemeVar('--t-chart-tick', '#57534E');
                chart.data.datasets[0].borderColor = viewsColor;
                chart.data.datasets[0].pointBorderColor = viewsColor;
                chart.data.datasets[0].pointBackgroundColor = surfaceColor;
                chart.data.datasets[1].pointBorderColor = brandInk;
                chart.data.datasets[1].pointBackgroundColor = surfaceColor;
                chart.options.scales.y.grid.color = gridColor;
                chart.options.scales.y.ticks.color = tickColor;
                chart.options.scales.x.ticks.color = tickColor;
                chart.update();
            });
        })();
    </script>
@endpush
